<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClientBookingRequest;
use App\Mail\NewBookingMail;
use App\Models\Booking;
use App\Models\Room;
use App\Services\BookingBookedForResolver;
use App\Services\BookingOverlapChecker;
use App\Services\ConferenceComplimentaryQuota;
use App\Services\PrintingComplimentaryQuota;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpFoundation\Response;

class ClientBookingController extends Controller
{
    public function __construct(
        private readonly BookingOverlapChecker $overlapChecker,
        private readonly BookingBookedForResolver $bookedForResolver,
        private readonly ConferenceComplimentaryQuota $complimentaryQuota,
        private readonly PrintingComplimentaryQuota $printingQuota
    ) {}

    /**
     * List bookings for the authenticated member only.
     */
    public function index(Request $request): JsonResponse
    {
        $bookings = Booking::query()
            ->where('user_id', $request->user()->id)
          
            ->with(['room:id,name,slug'])
            ->orderByDesc('starts_at')
            ->get();

        return response()->json([
            'data' => $bookings,
            'total' => $bookings->count(),
        ], Response::HTTP_OK);
    }

    /**
     * Busy ranges for a room/day (same data as admin — disables taken slots).
     */
    public function availability(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'date' => ['required', 'date_format:Y-m-d'],
        ]);

        $dayStart = Carbon::parse($validated['date'], BookingOverlapChecker::TIMEZONE)->startOfDay()->utc();
        $dayEnd = $dayStart->copy()->addDay();

        $busy = Booking::query()
            ->where('room_id', (int) $validated['room_id'])
            ->whereIn('status', Booking::BLOCKING_STATUSES)
            ->where('starts_at', '<', $dayEnd)
            ->where('ends_at', '>', $dayStart)
            ->orderBy('starts_at')
            ->get(['starts_at', 'ends_at', 'mode', 'status'])
            ->map(fn (Booking $b) => [
                'starts_at' => $b->starts_at?->toIso8601String(),
                'ends_at' => $b->ends_at?->toIso8601String(),
                'mode' => $b->mode,
                'status' => $b->status,
            ])
            ->values()
            ->all();

        return response()->json([
            'data' => $busy,
        ], Response::HTTP_OK);
    }

    /**
     * Busy ranges for a room across an entire calendar month (IST) for members.
     */
    public function monthAvailability(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'month' => ['required', 'date_format:Y-m'],
        ]);

        $roomId = (int) $validated['room_id'];
        $monthStr = $validated['month'];

        $monthStart = Carbon::parse($monthStr . '-01', BookingOverlapChecker::TIMEZONE)->startOfMonth();
        $monthEnd = $monthStart->copy()->endOfMonth();

        $bookings = Booking::query()
            ->where('room_id', $roomId)
            ->whereIn('status', Booking::BLOCKING_STATUSES)
            ->where('starts_at', '<', $monthEnd->copy()->utc())
            ->where('ends_at', '>', $monthStart->copy()->utc())
            ->orderBy('starts_at')
            ->get(['id', 'starts_at', 'ends_at', 'mode', 'status']);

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
     * Complimentary Conference minutes remaining for the authenticated member.
     */
    public function complimentary(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $around = isset($validated['date'])
            ? Carbon::parse($validated['date'], ConferenceComplimentaryQuota::TIMEZONE)
            : Carbon::now(ConferenceComplimentaryQuota::TIMEZONE);

        return response()->json([
            'data' => $this->complimentaryQuota->summary($request->user(), $around),
        ], Response::HTTP_OK);
    }

    /**
     * Complimentary Printing pages remaining for the authenticated member.
     */
    public function printingComplimentary(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $around = isset($validated['date'])
            ? Carbon::parse($validated['date'], PrintingComplimentaryQuota::TIMEZONE)
            : Carbon::now(PrintingComplimentaryQuota::TIMEZONE);

        return response()->json([
            'data' => $this->printingQuota->summary($request->user(), $around),
        ], Response::HTTP_OK);
    }

    /**
     * Member self-serve booking create (always for auth user).
     */
    public function store(StoreClientBookingRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $user = $request->user();
        $interval = $this->overlapChecker->resolveInterval($validated);
        $room = Room::query()->findOrFail((int) $validated['room_id']);
        $isPrinting = $room->slug === PrintingComplimentaryQuota::ROOM_SLUG;

        if (! $isPrinting && ($validated['mode'] ?? null) === Booking::MODE_TIME_SLOT) {
            $this->overlapChecker->assertValidTimeSlot(
                $interval['starts_at'],
                $interval['ends_at']
            );
        }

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

        if ($isPrinting) {
            $pages = (int) $validated['pages'];
            // Member printing always wants complimentary (partial OK); no ≥2h rule.
            $complimentaryPages = $this->printingQuota->allocateComplimentaryPages(
                $user,
                $room,
                $pages,
                $interval['starts_at'],
                null,
                true
            );
            $complimentaryMinutes = 0;
            $isComplimentary = $complimentaryPages > 0;
        } else {
            $pages = null;
            $complimentaryPages = 0;
            // Auto-complimentary only for Conference bookings lasting ≥ 2 hours (partial OK).
            $durationMinutes = (int) $interval['starts_at']->copy()->diffInMinutes($interval['ends_at']);
            $wantComplimentary = $durationMinutes >= 120;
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
            'user_id' => $user->id,
            'room_id' => $validated['room_id'],
            'mode' => $validated['mode'],
            'starts_at' => $interval['starts_at'],
            'ends_at' => $interval['ends_at'],
            'status' => Booking::STATUS_PENDING,
            'notes' => $validated['notes'] ?? null,
            'complimentary_minutes' => $complimentaryMinutes,
            'complimentary_pages' => $complimentaryPages,
            'pages' => $pages,
            'is_complimentary' => $isComplimentary,
            'booked_for_name' => $bookedFor['booked_for_name'],
            'team_member_id' => $bookedFor['team_member_id'],
            'created_by' => $user->id,
        ]);

        $booking->load(['user:id,name,email', 'room:id,name,slug']);

        try {
            Mail::to(env('MAIL_USERNAME'))->send(new NewBookingMail($booking));
        } catch (\Throwable $e) {
            Log::error('Failed to send new booking notification email: '.$e->getMessage());
        }

        return response()->json([
            'message' => 'Booking created successfully. Pending admin approval.',
            'data' => $booking,
        ], Response::HTTP_CREATED);
    }
}
