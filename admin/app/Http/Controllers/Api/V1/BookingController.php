<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\StoreBulkBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use App\Http\Requests\UpdateComplimentarySettingsRequest;
use App\Http\Requests\UpdatePrintingComplimentarySettingsRequest;
use App\Mail\BookingConfirmedMail;
use App\Models\AppSetting;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use App\Services\BookingBookedForResolver;
use App\Services\BookingOverlapChecker;
use App\Services\ConferenceComplimentaryQuota;
use App\Services\PrintingComplimentaryQuota;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class BookingController extends Controller
{
    public function __construct(
        private readonly BookingOverlapChecker $overlapChecker,
        private readonly BookingBookedForResolver $bookedForResolver,
        private readonly ConferenceComplimentaryQuota $complimentaryQuota,
        private readonly PrintingComplimentaryQuota $printingQuota
    ) {}

    /**
     * Admin list of bookings with filters.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Booking::query()->with(['user:id,name,email,account_type', 'user.teamMembers', 'room', 'creator:id,name']);

        if ($request->filled('room_id')) {
            $query->where('room_id', $request->integer('room_id'));
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->integer('user_id'));
        }

        if ($request->filled('booked_for_name')) {
            $query->where('booked_for_name', $request->string('booked_for_name')->toString());
        }

        if ($request->filled('date_from')) {
            $from = Carbon::parse($request->string('date_from')->toString(), BookingOverlapChecker::TIMEZONE)->startOfDay();
            $query->where('ends_at', '>', $from);
        }

        if ($request->filled('date_to')) {
            $to = Carbon::parse($request->string('date_to')->toString(), BookingOverlapChecker::TIMEZONE)->endOfDay();
            $query->where('starts_at', '<=', $to);
        }

        if ($request->filled('search')) {
            $term = '%'.$request->string('search')->toString().'%';
            $query->where(function ($q) use ($term) {
                $q->where('booked_for_name', 'like', $term)
                    ->orWhereHas('user', function ($u) use ($term) {
                        $u->where('name', 'like', $term)->orWhere('email', 'like', $term);
                    })
                    ->orWhereHas('room', fn ($r) => $r->where('name', 'like', $term));
            });
        }

        // Status tab counts: every active filter *except* status, so the tabs add up like the list does.
        $statusRows = (clone $query)
            ->reorder()
            ->select('status', DB::raw('COUNT(*) as aggregate'))
            ->groupBy('status')
            ->pluck('aggregate', 'status');
        $statusCounts = [
            'pending' => (int) ($statusRows[Booking::STATUS_PENDING] ?? 0),
            'confirmed' => (int) ($statusRows[Booking::STATUS_CONFIRMED] ?? 0),
            'completed' => (int) ($statusRows[Booking::STATUS_COMPLETED] ?? 0),
            'cancelled' => (int) ($statusRows[Booking::STATUS_CANCELLED] ?? 0),
        ];
        $statusCounts['active'] = $statusCounts['pending'] + $statusCounts['confirmed'];

        $status = $request->filled('status')
            ? $request->string('status')->toString()
            : 'active';

        if ($status === '' || $status === 'active') {
            $query->whereIn('status', Booking::BLOCKING_STATUSES);
        } else {
            $query->where('status', $status);
        }

        $perPage = (int) $request->query('per_page', 25);
        $bookings = $query->orderByDesc('starts_at')->paginate($perPage);

        return response()->json(
            array_merge($bookings->toArray(), ['status_counts' => $statusCounts]),
            Response::HTTP_OK
        );
    }

    /**
     * Busy ranges for a room on a calendar day (pending + confirmed).
     * Pass exclude_booking_id when editing so the current booking is not treated as a conflict.
     */
    public function availability(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'date' => ['required', 'date_format:Y-m-d'],
            'exclude_booking_id' => ['nullable', 'integer', Rule::exists('bookings', 'id')->whereNull('deleted_at')],
        ]);

        return response()->json([
            'data' => $this->busyRanges(
                (int) $validated['room_id'],
                $validated['date'],
                isset($validated['exclude_booking_id']) ? (int) $validated['exclude_booking_id'] : null
            ),
        ], Response::HTTP_OK);
    }

    /**
     * Busy ranges for a room across an entire calendar month (IST).
     * Pass exclude_booking_id when editing so the current booking is not treated as a conflict.
     */
    public function monthAvailability(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'month' => ['required', 'date_format:Y-m'],
            'exclude_booking_id' => ['nullable', 'integer', Rule::exists('bookings', 'id')->whereNull('deleted_at')],
        ]);

        $roomId = (int) $validated['room_id'];
        $monthStr = $validated['month'];
        $excludeBookingId = isset($validated['exclude_booking_id']) ? (int) $validated['exclude_booking_id'] : null;

        $monthStart = Carbon::parse($monthStr . '-01', BookingOverlapChecker::TIMEZONE)->startOfMonth();
        $monthEnd = $monthStart->copy()->endOfMonth();

        $query = Booking::query()
            ->where('room_id', $roomId)
            ->whereIn('status', Booking::BLOCKING_STATUSES)
            ->where('starts_at', '<', $monthEnd->copy()->utc())
            ->where('ends_at', '>', $monthStart->copy()->utc());

        if ($excludeBookingId !== null) {
            $query->where('id', '!=', $excludeBookingId);
        }

        $bookings = $query->orderBy('starts_at')->get(['id', 'starts_at', 'ends_at', 'mode', 'status']);

        $byDate = [];
        foreach ($bookings as $b) {
            $sIst = $b->starts_at?->timezone(BookingOverlapChecker::TIMEZONE);
            $eIst = $b->ends_at?->timezone(BookingOverlapChecker::TIMEZONE);
            if (!$sIst || !$eIst) continue;

            $cur = $sIst->copy()->startOfDay();
            $lastDay = $eIst->copy()->subSecond()->startOfDay();

            while ($cur->lte($lastDay)) {
                $dateKey = $cur->toDateString();
                if (!isset($byDate[$dateKey])) {
                    $byDate[$dateKey] = [];
                }
                $byDate[$dateKey][] = [
                    'id' => $b->id,
                    'starts_at' => $b->starts_at?->toIso8601String(),
                    'ends_at' => $b->ends_at?->toIso8601String(),
                    'mode' => $b->mode,
                    'status' => $b->status,
                ];
                $cur->addDay();
            }
        }

        return response()->json([
            'data' => [
                'month' => $monthStr,
                'dates' => $byDate,
            ],
        ], Response::HTTP_OK);
    }

    /**
     * Complimentary Conference minutes remaining for a member in an IST month.
     */
    public function complimentary(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', Rule::exists('users', 'id')->whereNull('deleted_at')],
            'date' => ['nullable', 'date_format:Y-m-d'],
            'exclude_booking_id' => ['nullable', 'integer', Rule::exists('bookings', 'id')->whereNull('deleted_at')],
        ]);

        $user = User::query()->findOrFail((int) $validated['user_id']);
        $around = isset($validated['date'])
            ? Carbon::parse($validated['date'], ConferenceComplimentaryQuota::TIMEZONE)
            : Carbon::now(ConferenceComplimentaryQuota::TIMEZONE);

        return response()->json([
            'data' => $this->complimentaryQuota->summary(
                $user,
                $around,
                isset($validated['exclude_booking_id']) ? (int) $validated['exclude_booking_id'] : null
            ),
        ], Response::HTTP_OK);
    }

    /**
     * Complimentary Printing pages remaining for a member in an IST month.
     */
    public function printingComplimentary(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', Rule::exists('users', 'id')->whereNull('deleted_at')],
            'date' => ['nullable', 'date_format:Y-m-d'],
            'exclude_booking_id' => ['nullable', 'integer', Rule::exists('bookings', 'id')->whereNull('deleted_at')],
        ]);

        $user = User::query()->findOrFail((int) $validated['user_id']);
        $around = isset($validated['date'])
            ? Carbon::parse($validated['date'], PrintingComplimentaryQuota::TIMEZONE)
            : Carbon::now(PrintingComplimentaryQuota::TIMEZONE);

        return response()->json([
            'data' => $this->printingQuota->summary(
                $user,
                $around,
                isset($validated['exclude_booking_id']) ? (int) $validated['exclude_booking_id'] : null
            ),
        ], Response::HTTP_OK);
    }

    /**
     * Global monthly complimentary Conference allowance (admin).
     */
    public function complimentarySettings(): JsonResponse
    {
        $minutes = $this->complimentaryQuota->allowanceMinutes();

        return response()->json([
            'data' => [
                'minutes' => $minutes,
                'hours' => round($minutes / 60, 2),
            ],
        ], Response::HTTP_OK);
    }

    /**
     * Update global monthly complimentary Conference allowance.
     */
    public function updateComplimentarySettings(UpdateComplimentarySettingsRequest $request): JsonResponse
    {
        $minutes = $request->resolvedMinutes();

        AppSetting::setValue(AppSetting::KEY_CONFERENCE_COMPLIMENTARY_MINUTES, $minutes);

        return response()->json([
            'message' => 'Complimentary settings updated.',
            'data' => [
                'minutes' => $minutes,
                'hours' => round($minutes / 60, 2),
            ],
        ], Response::HTTP_OK);
    }

    /**
     * Global monthly complimentary Printing allowance (admin).
     */
    public function printingComplimentarySettings(): JsonResponse
    {
        $pages = $this->printingQuota->allowancePages();

        return response()->json([
            'data' => [
                'pages' => $pages,
            ],
        ], Response::HTTP_OK);
    }

    /**
     * Update global monthly complimentary Printing allowance.
     */
    public function updatePrintingComplimentarySettings(UpdatePrintingComplimentarySettingsRequest $request): JsonResponse
    {
        $pages = $request->resolvedPages();

        AppSetting::setValue(AppSetting::KEY_PRINTING_COMPLIMENTARY_PAGES, $pages);

        return response()->json([
            'message' => 'Printing complimentary settings updated.',
            'data' => [
                'pages' => $pages,
            ],
        ], Response::HTTP_OK);
    }

    /**
     * Create a booking (admin only).
     */
    public function store(StoreBookingRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $interval = $this->overlapChecker->resolveInterval($validated);
        $room = Room::query()->findOrFail((int) $validated['room_id']);
        $isPrinting = $room->slug === PrintingComplimentaryQuota::ROOM_SLUG;

        if (! $isPrinting && ($validated['mode'] ?? null) === Booking::MODE_TIME_SLOT) {
            $this->overlapChecker->assertValidTimeSlot(
                $interval['starts_at'],
                $interval['ends_at']
            );
        }

        $user = User::query()->findOrFail((int) $validated['user_id']);
        $bookedFor = $this->bookedForResolver->resolve(
            $user,
            $validated['booked_for_name'] ?? null,
            $validated['team_member_id'] ?? null
        );

        if (! $isPrinting) {
            $this->overlapChecker->assertNoOverlap(
                (int) $validated['room_id'],
                $interval['starts_at'],
                $interval['ends_at']
            );
        }

        // Admin may explicitly choose Complimentary (true) or Extra (false).
        // Omitted defaults to wanting complimentary (partial allocation OK).
        $wantComplimentary = array_key_exists('is_complimentary', $validated)
            ? (bool) $validated['is_complimentary']
            : true;

        if ($isPrinting) {
            $pages = (int) $validated['pages'];
            $complimentaryPages = $this->printingQuota->allocateComplimentaryPages(
                $user,
                $room,
                $pages,
                $interval['starts_at'],
                null,
                $wantComplimentary
            );
            $complimentaryMinutes = 0;
            $isComplimentary = $complimentaryPages > 0;
        } else {
            $pages = null;
            $complimentaryPages = 0;
            $complimentaryMinutes = $this->complimentaryQuota->allocateComplimentaryMinutes(
                $user,
                $room,
                $validated['mode'],
                $interval['starts_at'],
                $interval['ends_at'],
                null,
                $wantComplimentary
            );
            $isComplimentary = $complimentaryMinutes > 0;
        }

        $booking = Booking::create([
            'user_id' => $validated['user_id'],
            'room_id' => $validated['room_id'],
            'mode' => $validated['mode'],
            'starts_at' => $interval['starts_at'],
            'ends_at' => $interval['ends_at'],
            'status' => Booking::STATUS_CONFIRMED,
            'notes' => $validated['notes'] ?? null,
            'complimentary_minutes' => $complimentaryMinutes,
            'complimentary_pages' => $complimentaryPages,
            'pages' => $pages,
            'is_complimentary' => $isComplimentary,
            'booked_for_name' => $bookedFor['booked_for_name'],
            'team_member_id' => $bookedFor['team_member_id'],
            'created_by' => $request->user()->id,
        ]);

        $booking->load(['user:id,name,email,account_type', 'user.teamMembers', 'room', 'creator:id,name']);

        return response()->json([
            'message' => 'Booking created successfully.',
            'data' => $booking,
        ], Response::HTTP_CREATED);
    }

    /**
     * Create multiple time-slot bookings (one per date) in a single transaction.
     * Fails entirely if any date conflicts or is invalid.
     */
    public function storeBulk(StoreBulkBookingRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $dates = collect($validated['dates'])->unique()->sort()->values()->all();
        $startTime = $validated['start_time'];
        $endTime = $validated['end_time'];

        $user = User::query()->findOrFail((int) $validated['user_id']);
        $bookedFor = $this->bookedForResolver->resolve(
            $user,
            $validated['booked_for_name'] ?? null,
            $validated['team_member_id'] ?? null
        );
        $room = Room::query()->findOrFail((int) $validated['room_id']);

        if ($room->slug === PrintingComplimentaryQuota::ROOM_SLUG) {
            throw ValidationException::withMessages([
                'room_id' => ['Bulk booking is not supported for the Printing room.'],
            ]);
        }

        $wantComplimentary = array_key_exists('is_complimentary', $validated)
            ? (bool) $validated['is_complimentary']
            : true;

        $resolved = [];
        $conflictDates = [];

        foreach ($dates as $date) {
            $interval = $this->overlapChecker->resolveInterval([
                'mode' => Booking::MODE_TIME_SLOT,
                'starts_at' => "{$date} {$startTime}:00",
                'ends_at' => "{$date} {$endTime}:00",
            ]);

            $this->overlapChecker->assertValidTimeSlot(
                $interval['starts_at'],
                $interval['ends_at']
            );

            try {
                $this->overlapChecker->assertNoOverlap(
                    (int) $validated['room_id'],
                    $interval['starts_at'],
                    $interval['ends_at']
                );
            } catch (ValidationException $e) {
                $conflictDates[] = $date;
                continue;
            }

            $resolved[] = [
                'date' => $date,
                'starts_at' => $interval['starts_at'],
                'ends_at' => $interval['ends_at'],
            ];
        }

        if ($conflictDates !== []) {
            throw ValidationException::withMessages([
                'dates' => [
                    'The following dates conflict with existing bookings: '.implode(', ', $conflictDates).'.',
                ],
            ]);
        }

        $created = DB::transaction(function () use (
            $request,
            $validated,
            $resolved,
            $user,
            $room,
            $bookedFor,
            $wantComplimentary
        ) {
            $bookings = [];

            foreach ($resolved as $item) {
                $complimentaryMinutes = $this->complimentaryQuota->allocateComplimentaryMinutes(
                    $user,
                    $room,
                    Booking::MODE_TIME_SLOT,
                    $item['starts_at'],
                    $item['ends_at'],
                    null,
                    $wantComplimentary
                );

                $booking = Booking::create([
                    'user_id' => $validated['user_id'],
                    'room_id' => $validated['room_id'],
                    'mode' => Booking::MODE_TIME_SLOT,
                    'starts_at' => $item['starts_at'],
                    'ends_at' => $item['ends_at'],
                    'status' => Booking::STATUS_CONFIRMED,
                    'notes' => $validated['notes'] ?? null,
                    'complimentary_minutes' => $complimentaryMinutes,
                    'complimentary_pages' => 0,
                    'pages' => null,
                    'is_complimentary' => $complimentaryMinutes > 0,
                    'booked_for_name' => $bookedFor['booked_for_name'],
                    'team_member_id' => $bookedFor['team_member_id'],
                    'created_by' => $request->user()->id,
                ]);

                $bookings[] = $booking->load(['user:id,name,email,account_type', 'user.teamMembers', 'room', 'creator:id,name']);
            }

            return $bookings;
        });

        $count = count($created);

        return response()->json([
            'message' => "Created {$count} bookings.",
            'data' => $created,
        ], Response::HTTP_CREATED);
    }

    /**
     * Show a single booking.
     */
    public function show(Booking $booking): JsonResponse
    {
        $booking->load(['user:id,name,email,account_type', 'user.teamMembers', 'room', 'creator:id,name', 'transactions']);

        return response()->json([
            'data' => $booking,
        ], Response::HTTP_OK);
    }

    /**
     * Update a booking.
     */
    public function update(UpdateBookingRequest $request, Booking $booking): JsonResponse
    {
        $validated = $request->validated();
        $wasPending = $booking->status === Booking::STATUS_PENDING;

        $mode = $validated['mode'] ?? $booking->mode;
        $roomId = (int) ($validated['room_id'] ?? $booking->room_id);
        $userId = (int) ($validated['user_id'] ?? $booking->user_id);

        $needsInterval = array_key_exists('mode', $validated)
            || array_key_exists('date', $validated)
            || array_key_exists('starts_at', $validated)
            || array_key_exists('ends_at', $validated)
            || array_key_exists('room_id', $validated)
            || array_key_exists('pages', $validated);

        if ($needsInterval) {
            $intervalInput = [
                'mode' => $mode,
                'date' => $validated['date'] ?? $booking->starts_at->timezone(BookingOverlapChecker::TIMEZONE)->toDateString(),
                'starts_at' => $validated['starts_at'] ?? $booking->starts_at->timezone(BookingOverlapChecker::TIMEZONE)->toDateTimeString(),
                'ends_at' => $validated['ends_at'] ?? $booking->ends_at->timezone(BookingOverlapChecker::TIMEZONE)->toDateTimeString(),
            ];
            $interval = $this->overlapChecker->resolveInterval($intervalInput);

            if ($mode === Booking::MODE_TIME_SLOT) {
                $this->overlapChecker->assertValidTimeSlot(
                    $interval['starts_at'],
                    $interval['ends_at']
                );
            }
        } else {
            $interval = [
                'starts_at' => $booking->starts_at,
                'ends_at' => $booking->ends_at,
            ];
        }

        $status = $validated['status'] ?? $booking->status;
        $room = Room::query()->findOrFail($roomId);
        $isPrinting = $room->slug === PrintingComplimentaryQuota::ROOM_SLUG;

        // pending/confirmed keep the slot blocked — re-check overlap (ignore self).
        // cancelled/completed free the slot — skip overlap check.
        // Printing usage logs skip overlap entirely.
        if (! $isPrinting && in_array($status, Booking::BLOCKING_STATUSES, true)) {
            $this->overlapChecker->assertNoOverlap(
                $roomId,
                $interval['starts_at'],
                $interval['ends_at'],
                $booking->id
            );
        }

        $user = User::query()->findOrFail($userId);
        $bookedForName = array_key_exists('booked_for_name', $validated)
            ? $validated['booked_for_name']
            : $booking->booked_for_name;
        $teamMemberId = array_key_exists('team_member_id', $validated)
            ? $validated['team_member_id']
            : $booking->team_member_id;
        $bookedFor = $this->bookedForResolver->resolve($user, $bookedForName, $teamMemberId);

        if ($isPrinting) {
            $pages = (int) ($validated['pages'] ?? $booking->pages ?? 0);
            $wantComplimentary = array_key_exists('is_complimentary', $validated)
                ? (bool) $validated['is_complimentary']
                : ((int) $booking->complimentary_pages > 0 || (bool) $booking->is_complimentary);
            $complimentaryPages = $this->printingQuota->allocateComplimentaryPages(
                $user,
                $room,
                $pages,
                $interval['starts_at'],
                $booking->id,
                $wantComplimentary
            );
            $complimentaryMinutes = 0;
            $isComplimentary = $complimentaryPages > 0;
        } else {
            $pages = null;
            $complimentaryPages = 0;
            // Prefer explicit flag; otherwise keep wanting complimentary if this booking already had free minutes.
            $wantComplimentary = array_key_exists('is_complimentary', $validated)
                ? (bool) $validated['is_complimentary']
                : ((int) $booking->complimentary_minutes > 0 || (bool) $booking->is_complimentary);
            $complimentaryMinutes = $this->complimentaryQuota->allocateComplimentaryMinutes(
                $user,
                $room,
                $mode,
                $interval['starts_at'],
                $interval['ends_at'],
                $booking->id,
                $wantComplimentary
            );
            $isComplimentary = $complimentaryMinutes > 0;
        }

        $booking->update([
            'user_id' => $userId,
            'room_id' => $roomId,
            'mode' => $mode,
            'starts_at' => $interval['starts_at'],
            'ends_at' => $interval['ends_at'],
            'status' => $status,
            'notes' => array_key_exists('notes', $validated) ? $validated['notes'] : $booking->notes,
            'complimentary_minutes' => $complimentaryMinutes,
            'complimentary_pages' => $complimentaryPages,
            'pages' => $pages,
            'is_complimentary' => $isComplimentary,
            'booked_for_name' => $bookedFor['booked_for_name'],
            'team_member_id' => $bookedFor['team_member_id'],
        ]);

        $booking->load(['user:id,name,email,account_type', 'user.teamMembers', 'room', 'creator:id,name']);

        // Confirm mail goes to the member account email ($booking->user->email),
        // not booked_for_name / display aliases shown in the admin list.
        if ($wasPending && $status === Booking::STATUS_CONFIRMED && $booking->user?->email) {
            try {
                Mail::to($booking->user->email)->send(new BookingConfirmedMail($booking));
            } catch (\Throwable $e) {
                Log::error('Failed to send booking confirmed email to '.$booking->user->email.': '.$e->getMessage());
            }
        }

        return response()->json([
            'message' => 'Booking updated successfully.',
            'data' => $booking,
        ], Response::HTTP_OK);
    }

    /**
     * Soft delete a booking.
     */
    public function destroy(Booking $booking): JsonResponse
    {
        $booking->delete();

        return response()->json([
            'message' => 'Booking deleted successfully.',
        ], Response::HTTP_OK);
    }

    /**
     * @return list<array{id: int, starts_at: string, ends_at: string, mode: string, status: string}>
     */
    private function busyRanges(int $roomId, string $date, ?int $excludeBookingId = null): array
    {
        $dayStart = Carbon::parse($date, BookingOverlapChecker::TIMEZONE)->startOfDay()->utc();
        $dayEnd = $dayStart->copy()->addDay();

        $query = Booking::query()
            ->where('room_id', $roomId)
            ->whereIn('status', Booking::BLOCKING_STATUSES)
            ->where('starts_at', '<', $dayEnd)
            ->where('ends_at', '>', $dayStart);

        if ($excludeBookingId !== null) {
            $query->where('id', '!=', $excludeBookingId);
        }

        return $query
            ->orderBy('starts_at')
            ->get(['id', 'starts_at', 'ends_at', 'mode', 'status'])
            ->map(fn (Booking $b) => [
                'id' => $b->id,
                'starts_at' => $b->starts_at?->toIso8601String(),
                'ends_at' => $b->ends_at?->toIso8601String(),
                'mode' => $b->mode,
                'status' => $b->status,
            ])
            ->values()
            ->all();
    }
}
