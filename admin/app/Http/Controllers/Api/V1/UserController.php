<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use App\Models\User;
use App\Notifications\MemberWelcomeNotification;
use App\Services\SoftDeleteCascade;
use App\Support\DeskCapacity;
use App\Support\MemberMembershipFields;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Database\QueryException;
class UserController extends Controller
{
    public function __construct(
        private readonly SoftDeleteCascade $softDeleteCascade
    ) {}

    /**
     * Display a listing of system users (Superadmin only).
     */
    /**
     * Display a listing of system users/members (Admin & Superadmin).
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->query('per_page', 15);
        $showDeleted = $request->boolean('deleted');

        // Role + search filters, shared by the list and the tab counts.
        $applyBase = function ($q) use ($request) {
            if ($request->has('role') && $request->role !== '') {
                $q->where('role', $request->role);
            } else {
                $q->where('role', '!=', 'superadmin');
            }

            if ($request->has('search') && $request->search !== '') {
                $search = $request->search;
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%")
                      ->orWhere('desk_number', 'like', "%{$search}%")
                      ->orWhere('notes', 'like', "%{$search}%");
                });
            }

            return $q;
        };

        $query = $applyBase(User::query());

        // Account-type tab counts (active members only, so deleted members never count in "All").
        $typeRows = (clone $query)
            ->reorder()
            ->select('account_type', DB::raw('COUNT(*) as aggregate'))
            ->groupBy('account_type')
            ->pluck('aggregate', 'account_type');
        $businessCount = (int) ($typeRows['business'] ?? 0);
        $typeCounts = [
            'business' => $businessCount,
            'individual' => (int) $typeRows->sum() - $businessCount,
            'all' => (int) $typeRows->sum(),
            'deleted' => $applyBase(User::onlyTrashed())->count(),
        ];

        if ($showDeleted) {
            $listQuery = $applyBase(User::onlyTrashed())->orderBy('deleted_at', 'desc');
        } else {
            if ($request->has('account_type') && $request->account_type !== '') {
                $query->where('account_type', $request->account_type);
            }
            $listQuery = $query->orderBy('id', 'desc');
        }

        $users = $listQuery->with('teamMembers')->paginate($perPage);

        return response()->json(
            array_merge($users->toArray(), ['type_counts' => $typeCounts]),
            Response::HTTP_OK
        );
    }
    /**
     * Store a newly created user (Admin & Superadmin).
     * Password is optional — admin can create without password.
     * A welcome email with a set-password link is sent automatically.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'prefix' => ['nullable', 'string', Rule::in(User::PREFIXES)],
            'email' => ['required', 'email', Rule::unique('users', 'email')->whereNull('deleted_at'), 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => ['nullable', 'in:superadmin,admin,member'],
            'account_type' => ['nullable', 'string', 'max:50'],
            'desk_number' => ['nullable', 'string', 'max:255'],
            'desk_count' => ['nullable', 'integer', 'min:'.DeskCapacity::MIN, 'max:'.DeskCapacity::MAX],
            'gstin' => ['nullable', 'string', 'max:15', 'regex:/^$|^[0-9A-Z]{15}$/i'],
            'billing_address' => ['nullable', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:5000'],
            'is_active' => ['nullable', 'boolean'],
            'additional_members' => ['nullable'],
            ...MemberMembershipFields::rules(),
        ]);

        if (!isset($validated['role'])) {
            $validated['role'] = 'member';
        }

        // Extract additional members if provided
        $additionalMembers = [];
        if (!empty($validated['additional_members'])) {
            if (is_string($validated['additional_members'])) {
                $additionalMembers = json_decode($validated['additional_members'], true) ?? [];
            } elseif (is_array($validated['additional_members'])) {
                $additionalMembers = $validated['additional_members'];
            }
        }
        unset($validated['additional_members']);

        // If no password provided, store null — user must set via welcome email link
        if (empty($validated['password'])) {
            $validated['password'] = null;
        }

        $documents = [];

        if ($request->hasFile('aadhar_pan_cards')) {
            foreach ($request->file('aadhar_pan_cards') as $file) {
                static::processUploadedFile($file, 'aadhar_pan', $documents);
            }
        }

        if ($request->hasFile('register_certificate')) {
            static::processUploadedFile($request->file('register_certificate'), 'register_certificate', $documents);
        }

        if ($request->hasFile('gst_certificate')) {
            static::processUploadedFile($request->file('gst_certificate'), 'gst_certificate', $documents);
        }

        if ($request->hasFile('aadhar_card')) {
            static::processUploadedFile($request->file('aadhar_card'), 'aadhar_card', $documents);
        }

        if ($request->hasFile('pan_card')) {
            static::processUploadedFile($request->file('pan_card'), 'pan_card', $documents);
        }

        $validated['documents'] = $documents;

        if (array_key_exists('gstin', $validated)) {
            $validated['gstin'] = strtoupper(trim((string) ($validated['gstin'] ?? ''))) ?: null;
        }

        $validated = MemberMembershipFields::apply($validated, null, true);

        $accountType = $validated['account_type'] ?? 'individual';
        $isBusiness = $accountType === 'business';
        $deskCapacity = DeskCapacity::normalize($validated['desk_count'] ?? null, $isBusiness);
        $validated['desk_count'] = DeskCapacity::toStorage($deskCapacity, $isBusiness);

        if ($isBusiness) {
            DeskCapacity::assertCreateMembersMatchCapacity(
                $deskCapacity ?? DeskCapacity::MIN,
                $additionalMembers
            );
        }

        // Password hashed automatically via model cast if not null
                // A deleted (soft-deleted) member with this email still exists and users.email is UNIQUE.
        // Restore that record with the new details instead of inserting a duplicate.
        try {
            $deletedUser = User::onlyTrashed()->where('email', $validated['email'])->first();

            if ($deletedUser) {
                $deletedUser->restore();
                $validated['is_active'] = $validated['is_active'] ?? true;
                $deletedUser->update($validated);
                $user = $deletedUser->fresh();
            } else {
                // Password hashed automatically via model cast if not null
                $user = User::create($validated);
            }
        } catch (QueryException $e) {
            $message = $e->getMessage();
            if (str_contains($message, '1062') || str_contains($message, 'UNIQUE constraint failed') || stripos($message, 'Duplicate entry') !== false) {
                throw ValidationException::withMessages([
                    'email' => ['This email is already registered.'],
                ]);
            }
            throw $e;
        }

        if (!empty($additionalMembers) && ($user->account_type ?? 'individual') === 'business') {
            static::createTeamMembersForCompany($user, $additionalMembers);
        }

        // Send welcome email with password set link
        try {
            $token = Str::random(64);
            DB::table('password_reset_tokens')->upsert(
                ['email' => $user->email, 'token' => Hash::make($token), 'created_at' => now()],
                ['email'],
                ['token', 'created_at']
            );
            $setPasswordUrl = config('app.url') . '/set-password?token=' . $token . '&email=' . urlencode($user->email);
            $user->notify(new MemberWelcomeNotification($setPasswordUrl, $user->name));
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Welcome email failed for user ' . $user->id . ': ' . $e->getMessage());
        }

        return response()->json([
            'message' => 'User created successfully. A welcome email has been sent.',
            'data' => $user->fresh(['teamMembers']),
        ], Response::HTTP_CREATED);
    }

    /**
     * Display specified user.
     */
    public function show(User $user): JsonResponse
    {
        $user->load('teamMembers');

        return response()->json([
            'data' => $user,
        ], Response::HTTP_OK);
    }

    /**
     * Update specified user details.
     */
    public function update(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'prefix' => ['nullable', 'string', Rule::in(User::PREFIXES)],
            'email' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('users', 'email')->whereNull('deleted_at')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:50'],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => ['sometimes', 'required', 'in:superadmin,admin,member'],
            'account_type' => ['nullable', 'string', 'max:50'],
            'desk_number' => ['nullable', 'string', 'max:255'],
            'desk_count' => ['nullable', 'integer', 'min:'.DeskCapacity::MIN, 'max:'.DeskCapacity::MAX],
            'gstin' => ['nullable', 'string', 'max:15', 'regex:/^$|^[0-9A-Z]{15}$/i'],
            'billing_address' => ['nullable', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:5000'],
            'is_active' => ['nullable', 'boolean'],
            'additional_members' => ['nullable'],
            'remove_document_ids' => ['nullable'],
            ...MemberMembershipFields::rules(),
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $additionalMembers = [];
        if (! empty($validated['additional_members'])) {
            if (is_string($validated['additional_members'])) {
                $additionalMembers = json_decode($validated['additional_members'], true) ?? [];
            } elseif (is_array($validated['additional_members'])) {
                $additionalMembers = $validated['additional_members'];
            }
        }
        unset($validated['additional_members']);

        $documents = User::normalizeDocumentsArray($user->documents ?? []);

        // Remove deleted company/individual documents if remove_document_ids is supplied
        if ($request->has('remove_document_ids')) {
            $documents = static::filterDocumentsRemovingIds(
                $documents,
                $request->input('remove_document_ids')
            );
        }

        // Company-level document uploads (registration, GST, business aadhar_pan_cards)
        if ($request->hasFile('aadhar_pan_cards')) {
            foreach ($request->file('aadhar_pan_cards') as $file) {
                static::processUploadedFile($file, 'aadhar_pan', $documents);
            }
        }

        if ($request->hasFile('register_certificate')) {
            static::processUploadedFile($request->file('register_certificate'), 'register_certificate', $documents);
        }

        if ($request->hasFile('gst_certificate')) {
            static::processUploadedFile($request->file('gst_certificate'), 'gst_certificate', $documents);
        }

        if ($request->hasFile('aadhar_card')) {
            static::processUploadedFile($request->file('aadhar_card'), 'aadhar_card', $documents);
        }

        if ($request->hasFile('pan_card')) {
            static::processUploadedFile($request->file('pan_card'), 'pan_card', $documents);
        }

        $validated['documents'] = User::normalizeDocumentsArray($documents);

        if (array_key_exists('gstin', $validated)) {
            $validated['gstin'] = strtoupper(trim((string) ($validated['gstin'] ?? ''))) ?: null;
        }

        $validated = MemberMembershipFields::apply($validated, $user, false);

        $accountType = $validated['account_type'] ?? $user->account_type ?? 'individual';
        $isBusiness = $accountType === 'business';
        
        if (array_key_exists('prefix', $validated)) {
            $validated['prefix'] = ($validated['prefix'] ?? '') !== '' ? $validated['prefix'] : null;
        }
        if (array_key_exists('desk_count', $validated) || $isBusiness) {
            $rawDesk = array_key_exists('desk_count', $validated)
                ? $validated['desk_count']
                : $user->desk_count;
            $deskCapacity = DeskCapacity::normalize($rawDesk, $isBusiness);
            $validated['desk_count'] = DeskCapacity::toStorage($deskCapacity, $isBusiness);

            if ($isBusiness && $deskCapacity !== null) {
                DeskCapacity::assertDeskCountAllowsMembers($user, $deskCapacity);
            }
        }

        try {
            $user->update($validated);
        } catch (QueryException $e) {
            $message = $e->getMessage();
            if (str_contains($message, '1062') || str_contains($message, 'UNIQUE constraint failed') || stripos($message, 'Duplicate entry') !== false) {
                throw ValidationException::withMessages([
                    'email' => ['This email is already registered.'],
                ]);
            }
            throw $e;
        }

        if ($isBusiness && ! empty($additionalMembers)) {
            static::createTeamMembersForCompany($user->fresh(), $additionalMembers);
        }

        return response()->json([
            'message' => 'User updated successfully.',
            'data' => $user->fresh(['teamMembers']),
        ], Response::HTTP_OK);
    }

    /**
     * Remove specified user with self-delete and last superadmin guards.
     */
    public function destroy(Request $request, User $user): JsonResponse
    {
        // Guard 1: Cannot delete self
        if ($user->id === $request->user()->id) {
            return response()->json([
                'message' => 'Forbidden: You cannot delete your own account.',
            ], Response::HTTP_FORBIDDEN);
        }

        // Guard 2: Cannot delete last superadmin
        if ($user->role === 'superadmin' && User::where('role', 'superadmin')->count() <= 1) {
            return response()->json([
                'message' => 'Forbidden: Cannot delete the system\'s last remaining superadmin.',
            ], Response::HTTP_FORBIDDEN);
        }

        $this->softDeleteCascade->softDeleteUserAndDependents($user);

        return response()->json([
            'message' => 'User deleted successfully.',
        ], Response::HTTP_OK);
    }
    /**
     * Restore a soft-deleted member (Admin & Superadmin).
     */
    public function restore(int $id): JsonResponse
    {
        $user = User::onlyTrashed()->findOrFail($id);

        $this->softDeleteCascade->restoreUserAndDependents($user);

        return response()->json([
            'message' => 'Member restored successfully.',
            'data' => $user->fresh(['teamMembers']),
        ], Response::HTTP_OK);
    }
    /**
     * Admin login-as (impersonate) user.
     * Works regardless of whether the user has set a password.
     */
    public function loginAsUser(User $user): JsonResponse
    {
        if ($user->trashed()) {
            return response()->json([
                'message' => 'Cannot impersonate a deleted account.',
            ], Response::HTTP_FORBIDDEN);
        }

        if (!$user->is_active) {
            return response()->json([
                'message' => 'Cannot impersonate a deactivated account.',
            ], Response::HTTP_FORBIDDEN);
        }

        // Revoke any existing impersonate tokens for this user to keep it clean
        $user->tokens()->where('name', 'admin_impersonate_token')->delete();
        $token = $user->createToken('admin_impersonate_token')->plainTextToken;

        return response()->json([
            'message' => 'Logged in as user successfully.',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role,
                'is_active' => $user->is_active,
                'account_type' => $user->account_type,
                'desk_number' => $user->desk_number,
                'desk_count' => $user->desk_count,
            ],
            'redirect_url' => '/dashboard',
        ], Response::HTTP_OK);
    }

    /**
     * Admin login-as for nested team members is disabled.
     * Team members cannot be impersonated from admin; use the company account instead.
     */
    public function loginAsTeamMember(User $user, TeamMember $teamMember): JsonResponse
    {
        return response()->json([
            'message' => 'Team members cannot be logged in as from admin. Use the company account Login-as instead.',
        ], Response::HTTP_FORBIDDEN);
    }

    /**
     * List active team members for a business account.
     */
    public function indexTeamMembers(User $user): JsonResponse
    {
        $this->assertBusinessCompany($user);

        return response()->json([
            'data' => $user->teamMembers()->orderBy('id')->get(),
        ], Response::HTTP_OK);
    }

    /**
     * Add a team member to a business account.
     */
    public function storeTeamMember(Request $request, User $user): JsonResponse
    {
        $this->assertBusinessCompany($user);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'desk_number' => ['nullable', 'string', 'max:255'],
        ]);

        $user->assertCanAddTeamMembers(1);

        $documents = [];
        if ($request->hasFile('aadhar_card')) {
            static::processUploadedFile($request->file('aadhar_card'), 'aadhar_card', $documents);
        }
        if ($request->hasFile('pan_card')) {
            static::processUploadedFile($request->file('pan_card'), 'pan_card', $documents);
        }

        $member = $user->teamMembers()->create([
            ...$validated,
            'documents' => User::normalizeDocumentsArray($documents),
        ]);

        return response()->json([
            'message' => 'Team member added successfully.',
            'data' => $member,
        ], Response::HTTP_CREATED);
    }

    /**
     * Update a team member on a business account.
     */
    public function updateTeamMember(Request $request, User $user, TeamMember $teamMember): JsonResponse
    {
        $this->assertTeamMemberBelongsToCompany($user, $teamMember);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'desk_number' => ['nullable', 'string', 'max:255'],
            'remove_document_ids' => ['nullable'],
        ]);

        $documents = User::normalizeDocumentsArray($teamMember->documents ?? []);

        if ($request->has('remove_document_ids')) {
            $documents = static::filterDocumentsRemovingIds(
                $documents,
                $request->input('remove_document_ids')
            );
        }

        if ($request->hasFile('aadhar_card')) {
            static::processUploadedFile($request->file('aadhar_card'), 'aadhar_card', $documents);
        }

        if ($request->hasFile('pan_card')) {
            static::processUploadedFile($request->file('pan_card'), 'pan_card', $documents);
        }

        unset($validated['remove_document_ids']);
        $validated['documents'] = User::normalizeDocumentsArray($documents);

        $teamMember->update($validated);

        return response()->json([
            'message' => 'Team member updated successfully.',
            'data' => $teamMember->fresh(),
        ], Response::HTTP_OK);
    }

    /**
     * Remove a nested team member from a business account.
     * Soft-deletes that member's bookings.
     */
    public function destroyTeamMember(User $user, TeamMember $teamMember): JsonResponse
    {
        if ($user->trashed()) {
            return response()->json([
                'message' => 'Cannot modify a deleted account.',
            ], Response::HTTP_FORBIDDEN);
        }

        $this->assertBusinessCompany($user);
        $this->assertTeamMemberBelongsToCompany($user, $teamMember);
        $this->softDeleteCascade->removeTeamMember($teamMember);

        return response()->json([
            'message' => 'Team member removed successfully.',
            'data' => $user->fresh(['teamMembers']),
        ], Response::HTTP_OK);
    }

    /**
     * Create team member rows from a members array (e.g. enquiry convert).
     *
     * @param  list<array<string, mixed>>  $members
     */
    public static function createTeamMembersForCompany(User $user, array $members): void
    {
        if (($user->account_type ?? 'individual') !== 'business') {
            return;
        }

        $adding = DeskCapacity::countCreatableMembers($members);
        if ($adding > 0) {
            DeskCapacity::assertCanAdd($user, $adding);
        }

        foreach ($members as $member) {
            if (! is_array($member)) {
                continue;
            }

            $name = trim((string) ($member['name'] ?? ''));
            $email = trim((string) ($member['email'] ?? ''));
            $phone = trim((string) ($member['phone'] ?? ''));
            $deskNumber = trim((string) ($member['desk_number'] ?? ''));

            if ($name === '' && $email === '' && $phone === '') {
                continue;
            }

            $user->teamMembers()->create([
                'name' => $name !== '' ? $name : 'Team Member',
                'email' => $email !== '' ? $email : null,
                'phone' => $phone !== '' ? $phone : null,
                'desk_number' => $deskNumber !== '' ? $deskNumber : null,
                'documents' => User::normalizeDocumentsArray($member['documents'] ?? []),
            ]);
        }
    }

    private function assertBusinessCompany(User $user): void
    {
        if ($user->trashed()) {
            throw ValidationException::withMessages([
                'user' => ['Cannot modify a deleted account.'],
            ]);
        }

        if (($user->account_type ?? 'individual') !== 'business') {
            throw ValidationException::withMessages([
                'account_type' => ['Team members are only available for business accounts.'],
            ]);
        }
    }

    private function assertTeamMemberBelongsToCompany(User $user, TeamMember $teamMember): void
    {
        if ((int) $teamMember->company_user_id !== (int) $user->id || $teamMember->trashed()) {
            abort(Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * Set password from token link (welcome email flow).
     * Public endpoint — no auth required.
     */
    public function setPassword(Request $request): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'token' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$record) {
            return response()->json(['message' => 'Invalid or expired reset link.'], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $expireMinutes = (int) config('auth.passwords.users.expire');
        // Absolute=true: Carbon 3 returns signed minutes (negative when created_at is in the past).
        if (now()->diffInMinutes($record->created_at, true) > $expireMinutes) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return response()->json(['message' => 'This link has expired (1 hour). Please request a new one.'], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        if (!Hash::check($request->token, $record->token)) {
            return response()->json(['message' => 'Invalid or expired reset link.'], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json(['message' => 'User not found.'], Response::HTTP_NOT_FOUND);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        // Auto-login after password set
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Password set successfully. You are now logged in.',
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'account_type' => $user->account_type,
            ],
        ], Response::HTTP_OK);
    }

    /**
     * Validate a set-password token without consuming it (public).
     * Used by the set-password page on load to show form vs expired/used UI.
     */
    public function validateSetPassword(Request $request): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'token' => ['required', 'string'],
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$record) {
            return response()->json(['valid' => false, 'reason' => 'invalid']);
        }

        if (!Hash::check($request->token, $record->token)) {
            return response()->json(['valid' => false, 'reason' => 'invalid']);
        }

        $expireMinutes = (int) config('auth.passwords.users.expire');
        if (now()->diffInMinutes($record->created_at, true) > $expireMinutes) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();

            return response()->json(['valid' => false, 'reason' => 'expired']);
        }

        return response()->json(['valid' => true]);
    }

    /**
     * Request a password reset / resend welcome email (public).
     */
    public function requestPasswordReset(Request $request): JsonResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            // Return success to not leak account existence
            return response()->json(['message' => 'If an account exists, a reset link has been sent.'], Response::HTTP_OK);
        }

        try {
            $token = Str::random(64);
            DB::table('password_reset_tokens')->upsert(
                ['email' => $user->email, 'token' => Hash::make($token), 'created_at' => now()],
                ['email'],
                ['token', 'created_at']
            );
            $setPasswordUrl = config('app.url') . '/set-password?token=' . $token . '&email=' . urlencode($user->email);
            $user->notify(new MemberWelcomeNotification($setPasswordUrl, $user->name));
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Password reset email failed: ' . $e->getMessage());
        }

        return response()->json(['message' => 'If an account exists, a reset link has been sent.'], Response::HTTP_OK);
    }

    /**
     * Remove matching document entries and delete their physical files.
     *
     * @param  array<int, array<string, mixed>>  $documents
     * @param  mixed  $removeIds
     * @return array<int, array<string, mixed>>
     */
    private static function filterDocumentsRemovingIds(array $documents, $removeIds): array
    {
        if (is_string($removeIds)) {
            $removeIds = json_decode($removeIds, true) ?? [];
        }
        if (!is_array($removeIds) || empty($removeIds)) {
            return $documents;
        }

        $removeIds = array_values(array_filter($removeIds, function ($id) {
            return $id !== null && $id !== '';
        }));
        if (empty($removeIds)) {
            return $documents;
        }

        $filtered = array_values(array_filter($documents, function ($doc) use ($removeIds) {
            $docId = (string) ($doc['id'] ?? '');
            $docPath = (string) ($doc['path'] ?? '');
            $docName = (string) ($doc['name'] ?? '');

            foreach ($removeIds as $rem) {
                $remStr = (string) $rem;
                if ($remStr === '') {
                    continue;
                }

                if ($docId !== '' && $docId === $remStr) {
                    static::deletePhysicalStorageFile($docPath);

                    return false;
                }
                if ($docPath !== '' && ($docPath === $remStr || str_contains($docPath, $remStr) || str_contains($remStr, basename($docPath)))) {
                    static::deletePhysicalStorageFile($docPath);

                    return false;
                }
                if ($docName !== '' && $docName === $remStr) {
                    static::deletePhysicalStorageFile($docPath);

                    return false;
                }
            }

            return true;
        }));

        // Also delete any path-like remove tokens even if already absent from the array
        // (e.g. client already omitted the doc while still requesting file cleanup).
        foreach ($removeIds as $rem) {
            $remStr = (string) $rem;
            if ($remStr === '') {
                continue;
            }
            if (str_contains($remStr, '/') || str_contains($remStr, 'user_documents') || str_contains($remStr, 'storage')) {
                static::deletePhysicalStorageFile($remStr);
            }
        }

        return $filtered;
    }

    /**
     * Delete physical file from public storage disk if exists.
     */
    private static function deletePhysicalStorageFile(?string $path): void
    {
        if (empty($path)) {
            return;
        }
        $relativePath = ltrim(str_replace(['\\', '/storage/'], ['/', ''], $path), '/');
        if ($relativePath === '' || str_contains($relativePath, '..')) {
            return;
        }
        $disk = \Illuminate\Support\Facades\Storage::disk('public');
        if ($disk->exists($relativePath)) {
            $disk->delete($relativePath);
        }
        $absolute = storage_path('app/public/' . $relativePath);
        if (is_file($absolute)) {
            @unlink($absolute);
        }
    }

    /**
     * Process uploaded file with automatic unique display name suffixing (_01, _02) and safe storage path.
     */
    private static function processUploadedFile($file, string $type, array &$documents): void
    {
        if (!$file || !$file->isValid()) return;

        $originalName = $file->getClientOriginalName();
        $ext = $file->getClientOriginalExtension();
        $filenameWithoutExt = pathinfo($originalName, PATHINFO_FILENAME);

        // Check for duplicate names among existing documents
        $existingNames = array_map(function ($d) {
            return is_array($d) ? ($d['name'] ?? '') : '';
        }, $documents);

        $finalName = $originalName;
        $counter = 1;
        while (in_array($finalName, $existingNames, true)) {
            $suffix = sprintf('_%02d', $counter);
            $finalName = $ext ? "{$filenameWithoutExt}{$suffix}.{$ext}" : "{$filenameWithoutExt}{$suffix}";
            $counter++;
        }

        // Store file with unique name on public storage disk
        $safeFileName = \Illuminate\Support\Str::slug($filenameWithoutExt) . '_' . time() . '_' . \Illuminate\Support\Str::random(4) . ($ext ? '.' . $ext : '');
        $path = $file->storeAs('user_documents', $safeFileName, 'public');

        $documents[] = [
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => $type,
            'name' => $finalName,
            'path' => '/storage/' . $path,
        ];
    }
}
