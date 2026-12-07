<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactRequest;
use App\Mail\UserWelcomeMail;
use App\Models\ContactForm;
use App\Models\User;
use App\Http\Controllers\Api\V1\UserController;
use App\Services\BookingOverlapChecker;
use App\Services\SoftDeleteCascade;
use App\Support\DeskCapacity;
use App\Support\MemberMembershipFields;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class EnquiryController extends Controller
{
    public function __construct(
        private readonly SoftDeleteCascade $softDeleteCascade
    ) {}

    /**
     * Display a listing of enquiries with optional filtering and pagination.
     */
    public function index(Request $request): JsonResponse
    {
        $showDeleted = $request->boolean('deleted');
        $query = ContactForm::query();

        if ($request->has('team_size') && $request->team_size !== '') {
            $query->where('team_size', $request->team_size);
        }

        if ($request->has('source') && $request->source !== '') {
            $query->where('source', $request->source);
        }

        if ($request->has('follow_up_date') && $request->follow_up_date !== '') {
            $query->whereDate('follow_up_date', $request->follow_up_date);
        }

        if ($request->has('shift_time') && $request->shift_time !== '') {
            $query->whereDate('shift_time', $request->shift_time);
        }

        // Created-at range (inclusive calendar days in the business timezone), used by the dashboard period filter.
        if ($request->filled('date_from')) {
            try {
                $from = Carbon::parse($request->string('date_from')->toString(), BookingOverlapChecker::TIMEZONE)->startOfDay();
                $query->where('created_at', '>=', $from->copy()->utc());
            } catch (\Throwable) {
                // ignore malformed date_from
            }
        }

        if ($request->filled('date_to')) {
            try {
                $to = Carbon::parse($request->string('date_to')->toString(), BookingOverlapChecker::TIMEZONE)->endOfDay();
                $query->where('created_at', '<=', $to->copy()->utc());
            } catch (\Throwable) {
                // ignore malformed date_to
            }
        }

        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('industry', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        // Status tab counts: every active filter *except* status, so the tabs always add up to "All".
        $statusCounts = (clone $query)
            ->reorder()
            ->select('status', DB::raw('COUNT(*) as aggregate'))
            ->groupBy('status')
            ->pluck('aggregate', 'status');
        $statusCounts = [
            'New' => (int) ($statusCounts['New'] ?? 0),
            'Active' => (int) ($statusCounts['Active'] ?? 0),
            'Closed' => (int) ($statusCounts['Closed'] ?? 0),
            'all' => (int) $statusCounts->sum(),
            'deleted' => (clone $query)->reorder()->onlyTrashed()->count(),
        ];

        if ($showDeleted) {
            $query->onlyTrashed();
        } elseif ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        $sortField = $request->query('sort', 'date');
        $sortOrder = strtolower($request->query('order', 'desc')) === 'asc' ? 'asc' : 'desc';

        $allowedSort = [
            'name' => 'full_name',
            'team' => 'team_size',
            'source' => 'source',
            'industry' => 'industry',
            'address' => 'address',
            'shift_time' => 'shift_time',
            'status' => 'status',
            'follow_up' => 'follow_up_date',
            'date' => 'created_at',
            'id' => 'id'
        ];

        $dbSort = $allowedSort[$sortField] ?? 'id';

        $perPage = (int) $request->query('per_page', 25);
        $enquiries = $query->orderBy($dbSort, $sortOrder)->paginate($perPage);

        $payload = $enquiries->toArray();
        $payload['data'] = $this->withRepeatCounts($payload['data']);

        return response()->json(
            array_merge($payload, ['status_counts' => $statusCounts]),
            Response::HTTP_OK
        );
    }

    /**
     * Add `enquiry_count` to each row: 1 = first enquiry from this person, 2 = second, 3 = third...
     * Same person = same email (case-insensitive) or same phone; deleted enquiries are ignored.
     */
        /**
     * Add `enquiry_count` to each row: 1 = first enquiry from this phone number, 2 = second, 3 = third...
     * Matched by phone only (email is optional); deleted enquiries are ignored.
     */
    private function withRepeatCounts(array $rows): array
    {
        $phones = collect($rows)->pluck('phone')->filter()
            ->map(fn ($v) => trim((string) $v))->unique()->values()->all();

        if ($phones === []) {
            return array_map(fn ($row) => $row + ['enquiry_count' => 1], $rows);
        }

        $related = ContactForm::query()
            ->whereIn(DB::raw('TRIM(phone)'), $phones)
            ->get(['id', 'phone', 'created_at']);

        foreach ($rows as &$row) {
            $phone = trim((string) ($row['phone'] ?? ''));
            $self = $related->firstWhere('id', $row['id']);

            if ($phone === '' || ! $self) {
                $row['enquiry_count'] = 1;
                continue;
            }

            $selfTime = $self->created_at?->getTimestamp() ?? 0;

            $row['enquiry_count'] = $related->filter(function ($other) use ($self, $selfTime, $phone) {
                if (trim((string) $other->phone) !== $phone) {
                    return false;
                }
                $otherTime = $other->created_at?->getTimestamp() ?? 0;

                return $otherTime < $selfTime || ($otherTime === $selfTime && $other->id <= $self->id);
            })->count();
        }
        unset($row);

        return $rows;
    }

    /**
     * Store a newly created enquiry manually from admin.
     */
    public function store(StoreContactRequest $request): JsonResponse
    {
        $enquiry = ContactForm::create($request->validated());

        return response()->json([
            'message' => 'Enquiry created successfully.',
            'data' => $enquiry,
        ], Response::HTTP_CREATED);
    }

    /**
     * Display the specified enquiry.
     */
    public function show(ContactForm $enquiry): JsonResponse
    {
        return response()->json([
            'data' => $enquiry,
        ], Response::HTTP_OK);
    }
    /**
     * Other enquiries from the same person (same phone number), oldest first.
     * `data` excludes the enquiry being viewed; `current_number` / `total` tell where it sits (e.g. 3 of 3).
     */
    public function related(ContactForm $enquiry): JsonResponse
    {
        $phone = trim((string) $enquiry->phone);

        if ($phone === '') {
            return response()->json(['data' => [], 'current_number' => 1, 'total' => 1], Response::HTTP_OK);
        }

        $all = ContactForm::query()
            ->whereRaw('TRIM(phone) = ?', [$phone])
            ->orderBy('created_at')
            ->orderBy('id')
            ->get(['id', 'full_name', 'email', 'phone', 'team_size', 'industry', 'status', 'description', 'follow_up_date', 'created_at', 'user_id'])
            ->values()
            ->each(function ($row, $i) {
                $row->enquiry_number = $i + 1;
            });

        return response()->json([
            'data' => $all->where('id', '!=', $enquiry->id)->values(),
            'current_number' => $all->firstWhere('id', $enquiry->id)?->enquiry_number ?? 1,
            'total' => $all->count(),
        ], Response::HTTP_OK);
    }
    /**
     * Update the specified enquiry.
     */
    public function update(Request $request, ContactForm $enquiry): JsonResponse
    {
        $validated = $request->validate([
            'full_name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['sometimes', 'required', 'string', 'max:50'],
            'team_size' => ['sometimes', 'required', 'in:solo,2-5,6-10,11-20,20+'],
            'source' => ['nullable', 'string', 'max:100'],
            'industry' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string'],
            'shift_time' => ['nullable', 'date'],
            'description' => ['nullable', 'string'],
            'status' => ['sometimes', 'required', 'string', 'max:50'],
            'follow_up_date' => ['nullable', 'date'],
            'created_at' => ['nullable', 'date'],
        ]);

        if (array_key_exists('created_at', $validated) && $validated['created_at']) {
            DB::table('contact_form')
                ->where('id', $enquiry->id)
                ->update(['created_at' => $validated['created_at']]);
            unset($validated['created_at']);
        }

        $enquiry->update($validated);

        return response()->json([
            'message' => 'Enquiry updated successfully.',
            'data' => $enquiry,
        ], Response::HTTP_OK);
    }

    /**
     * Remove the specified enquiry.
     */
    public function destroy(ContactForm $enquiry): JsonResponse
    {
        $this->softDeleteCascade->softDeleteEnquiry($enquiry);

        return response()->json([
            'message' => 'Enquiry deleted successfully.',
        ], Response::HTTP_OK);
    }

    /**
     * Bulk delete enquiries.
     */
    public function bulkDelete(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:contact_form,id'],
        ]);

        $deletedCount = $this->softDeleteCascade->softDeleteEnquiries($validated['ids']);

        return response()->json([
            'message' => "Successfully deleted {$deletedCount} enquiry(ies).",
            'deleted_count' => $deletedCount,
        ], Response::HTTP_OK);
    }

    /**
     * Convert an enquiry into a User (member) account.
     */
    public function convertToUser(Request $request, ContactForm $enquiry): JsonResponse
    {
        $validated = $request->validate([
            'account_type' => ['nullable', 'in:individual,business'],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'prefix' => ['nullable', 'string', \Illuminate\Validation\Rule::in(User::PREFIXES)],
            'email' => ['sometimes', 'required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'password' => ['nullable', 'string', 'min:8'],
            'desk_number' => ['nullable', 'string', 'max:100'],
            'desk_count' => ['nullable', 'integer', 'min:'.DeskCapacity::MIN, 'max:'.DeskCapacity::MAX],
            'notes' => ['nullable', 'string', 'max:5000'],
            'additional_members' => ['nullable'],
            'aadhar_card' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
            'pan_card' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
            'aadhar_pan_cards' => ['nullable', 'array'],
            'aadhar_pan_cards.*' => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
            'register_certificate' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
            'gst_certificate' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
            ...MemberMembershipFields::rules(),
        ]);

        $validated = MemberMembershipFields::apply($validated, null, true);

        $accountType = $validated['account_type'] ?? 'individual';
        $email = $validated['email'] ?? $enquiry->email;
        $name = $validated['name'] ?? $enquiry->full_name;
        $prefix = ($validated['prefix'] ?? '') !== '' ? $validated['prefix'] : null;
        $phone = $validated['phone'] ?? $enquiry->phone;

        if (!$email) {
            return response()->json([
                'message' => 'An email address is required to create a user account.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        // Validate minimum 1 document requirement for Business Account
        if ($accountType === 'business') {
            $hasIdDoc = $request->hasFile('aadhar_card') ||
                        $request->hasFile('pan_card') ||
                        ($request->hasFile('aadhar_pan_cards') && count($request->file('aadhar_pan_cards')) > 0);

            if (!$hasIdDoc) {
                return response()->json([
                    'message' => 'At least one Aadhar or PAN card document is required for Business Account.',
                    'errors' => [
                        'aadhar_pan_cards' => ['At least one Aadhar or PAN card document is required.']
                    ]
                ], Response::HTTP_UNPROCESSABLE_ENTITY);
            }
        }

        // Store Uploaded Documents
        $documents = [];

        if ($request->hasFile('aadhar_card') && $request->file('aadhar_card')->isValid()) {
            $file = $request->file('aadhar_card');
            $path = $file->store('user_documents', 'public');
            $documents[] = [
                'id' => (string) Str::uuid(),
                'type' => 'aadhar_card',
                'name' => $file->getClientOriginalName(),
                'path' => '/storage/' . $path,
            ];
        }

        if ($request->hasFile('pan_card') && $request->file('pan_card')->isValid()) {
            $file = $request->file('pan_card');
            $path = $file->store('user_documents', 'public');
            $documents[] = [
                'id' => (string) Str::uuid(),
                'type' => 'pan_card',
                'name' => $file->getClientOriginalName(),
                'path' => '/storage/' . $path,
            ];
        }

        if ($request->hasFile('aadhar_pan_cards')) {
            foreach ($request->file('aadhar_pan_cards') as $file) {
                if ($file->isValid()) {
                    $path = $file->store('user_documents', 'public');
                    $documents[] = [
                        'id' => (string) Str::uuid(),
                        'type' => 'aadhar_pan',
                        'name' => $file->getClientOriginalName(),
                        'path' => '/storage/' . $path,
                    ];
                }
            }
        }

        if ($request->hasFile('register_certificate') && $request->file('register_certificate')->isValid()) {
            $file = $request->file('register_certificate');
            $path = $file->store('user_documents', 'public');
            $documents[] = [
                'id' => (string) Str::uuid(),
                'type' => 'register_certificate',
                'name' => $file->getClientOriginalName(),
                'path' => '/storage/' . $path,
            ];
        }

        if ($request->hasFile('gst_certificate') && $request->file('gst_certificate')->isValid()) {
            $file = $request->file('gst_certificate');
            $path = $file->store('user_documents', 'public');
            $documents[] = [
                'id' => (string) Str::uuid(),
                'type' => 'gst_certificate',
                'name' => $file->getClientOriginalName(),
                'path' => '/storage/' . $path,
            ];
        }

        // Parse Additional Members
        $additionalMembers = [];
        if (!empty($validated['additional_members'])) {
            if (is_string($validated['additional_members'])) {
                $additionalMembers = json_decode($validated['additional_members'], true) ?? [];
            } elseif (is_array($validated['additional_members'])) {
                $additionalMembers = $validated['additional_members'];
            }
        }

        $rawPassword = $validated['password'] ?? Str::random(10);

        $isBusiness = $accountType === 'business';
        $deskCapacity = DeskCapacity::normalize($validated['desk_count'] ?? null, $isBusiness);
        $deskCountStorage = DeskCapacity::toStorage($deskCapacity, $isBusiness);

        try {
            $user = User::withTrashed()->where('email', $email)->first();

            // Brand-new business accounts must exact-fill seats on create (same as UserController::store).
            if ($isBusiness && ! $user) {
                DeskCapacity::assertCreateMembersMatchCapacity(
                    $deskCapacity ?? DeskCapacity::MIN,
                    $additionalMembers
                );
            }

            if (!$user) {
                $user = User::create([
                    'name' => $name,
                    'prefix' => $prefix,
                    'email' => $email,
                    'phone' => $phone,
                    'password' => $rawPassword, // Auto hashed via 'password' => 'hashed' model cast
                    'role' => 'member',
                    'is_active' => true,
                    'account_type' => $accountType,
                    'desk_number' => $validated['desk_number'] ?? null,
                    'desk_count' => $deskCountStorage,
                    'notes' => $validated['notes'] ?? null,
                    'joining_date' => $validated['joining_date'] ?? null,
                    'last_date' => $validated['last_date'] ?? null,
                    'rent_amount' => $validated['rent_amount'] ?? null,
                    'auto_rent_gst' => (bool) ($validated['auto_rent_gst'] ?? false),
                    'documents' => $documents,
                ]);

                UserController::createTeamMembersForCompany($user, $additionalMembers);

                // Send Welcome Email with Login Credentials
                try {
                    $loginUrl = url('/login');
                    Mail::to($email)->send(new UserWelcomeMail($user, $rawPassword, $loginUrl));
                } catch (\Throwable $e) {
                    Log::error('Failed to send user welcome email: ' . $e->getMessage());
                }
            } elseif ($user->trashed()) {
                $user->restore();
                $user->update([
                    'name' => $name,
                    'prefix' => $prefix,
                    'phone' => $phone,
                    'account_type' => $accountType,
                    'desk_number' => $validated['desk_number'] ?? null,
                    'desk_count' => $deskCountStorage,
                    'documents' => array_merge($user->documents ?? [], $documents),
                    'is_active' => true,
                ]);
                if (! empty($additionalMembers)) {
                    UserController::createTeamMembersForCompany($user->fresh(), $additionalMembers);
                }
            } else {
                $nextDeskCount = array_key_exists('desk_count', $validated)
                    ? $deskCountStorage
                    : ($isBusiness
                        ? DeskCapacity::toStorage(DeskCapacity::normalize($user->desk_count, true), true)
                        : $user->desk_count);

                if ($isBusiness) {
                    $cap = DeskCapacity::normalize($nextDeskCount, true);
                    DeskCapacity::assertDeskCountAllowsMembers($user, $cap ?? DeskCapacity::MIN);
                }

                $user->update([
                    'account_type' => $accountType,
                    'desk_number' => $validated['desk_number'] ?? $user->desk_number,
                    'desk_count' => $nextDeskCount,
                    'documents' => array_merge($user->documents ?? [], $documents),
                ]);
                if (! empty($additionalMembers)) {
                    UserController::createTeamMembersForCompany($user->fresh(), $additionalMembers);
                }
            }

            // Link enquiry to user and mark as closed
            $enquiry->user_id = $user->id;
            $enquiry->status = 'Closed';
            $enquiry->save();
        } catch (QueryException $e) {
            if ($this->isDuplicateEmailConstraint($e)) {
                throw ValidationException::withMessages([
                    'email' => ['This email is already registered.'],
                ]);
            }
            throw $e;
        }

        return response()->json([
            'message' => 'User account successfully linked/created for this enquiry.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'account_type' => $user->account_type,
                'desk_number' => $user->desk_number,
                'desk_count' => $user->desk_count,
                'is_active' => $user->is_active,
            ],
            'enquiry' => $enquiry,
        ], Response::HTTP_OK);
    }

        /**
     * Restore a soft-deleted enquiry.
     */
    public function restore(int $id): JsonResponse
    {
        $enquiry = ContactForm::onlyTrashed()->findOrFail($id);
        $enquiry->restore();

        return response()->json([
            'message' => 'Enquiry restored successfully.',
            'data' => $enquiry->fresh(),
        ], Response::HTTP_OK);
    }
    
    private function isDuplicateEmailConstraint(QueryException $e): bool
    {
        $message = $e->getMessage();

        return str_contains($message, '1062')
            || str_contains($message, 'UNIQUE constraint failed')
            || (stripos($message, 'Duplicate entry') !== false && stripos($message, 'email') !== false)
            || (stripos($message, 'Integrity constraint') !== false && stripos($message, 'email') !== false);
    }
}
