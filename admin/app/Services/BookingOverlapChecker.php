<?php

namespace App\Services;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class BookingOverlapChecker
{
    public const TIMEZONE = 'Asia/Kolkata';

    /**
     * Resolve starts_at / ends_at for a booking from mode + date or slot fields.
     *
     * Full day uses Asia/Kolkata calendar day: [00:00, next day 00:00).
     *
     * @param  array<string, mixed>  $input
     * @return array{starts_at: Carbon, ends_at: Carbon}
     */
    public function resolveInterval(array $input): array
    {
        $mode = $input['mode'] ?? null;
        $tz = self::TIMEZONE;

        if ($mode === Booking::MODE_FULL_DAY) {
            $date = $input['date'] ?? null;
            if (!$date) {
                throw ValidationException::withMessages([
                    'date' => ['A booking date is required for full-day mode.'],
                ]);
            }

            $starts = Carbon::parse($date, $tz)->startOfDay();
            if ($starts->isSunday()) {
                throw ValidationException::withMessages([
                    'date' => ['Bookings cannot be made on Sundays (Office Closed).'],
                ]);
            }
            $ends = $starts->copy()->addDay();

            return [
                'starts_at' => $starts->copy()->utc(),
                'ends_at' => $ends->copy()->utc(),
            ];
        }

        if ($mode === Booking::MODE_PAGE_USAGE) {
            $date = $input['date'] ?? null;
            if (!$date) {
                throw ValidationException::withMessages([
                    'date' => ['A date is required for page usage mode.'],
                ]);
            }

            $starts = Carbon::parse($date, $tz)->startOfDay();
            $ends = $starts->copy()->addDay();

            return [
                'starts_at' => $starts->copy()->utc(),
                'ends_at' => $ends->copy()->utc(),
            ];
        }

        if ($mode === Booking::MODE_TIME_SLOT) {
            $startsRaw = $input['starts_at'] ?? null;
            $endsRaw = $input['ends_at'] ?? null;

            if (!$startsRaw || !$endsRaw) {
                throw ValidationException::withMessages([
                    'starts_at' => ['Start and end times are required for time-slot mode.'],
                ]);
            }

            $starts = Carbon::parse($startsRaw, $tz);
            $ends = Carbon::parse($endsRaw, $tz);

            if ($ends->lte($starts)) {
                throw ValidationException::withMessages([
                    'ends_at' => ['End time must be after start time.'],
                ]);
            }

            return [
                'starts_at' => $starts->copy()->utc(),
                'ends_at' => $ends->copy()->utc(),
            ];
        }

        throw ValidationException::withMessages([
            'mode' => ['Mode must be full_day, time_slot, or page_usage.'],
        ]);
    }

    /**
     * Enforce dynamic time-slot rules (IST): ends after start, ≥5 minutes, 5-minute alignment,
     * same calendar day, and within operating hours 09:00–19:00.
     *
     * @throws ValidationException
     */
    public function assertValidTimeSlot(Carbon $startsAt, Carbon $endsAt): void
    {
        $tz = self::TIMEZONE;
        $starts = $startsAt->copy()->timezone($tz);
        $ends = $endsAt->copy()->timezone($tz);

        if ($ends->lte($starts)) {
            throw ValidationException::withMessages([
                'ends_at' => ['End time must be after start time.'],
            ]);
        }

        if ($starts->diffInMinutes($ends) < 5) {
            throw ValidationException::withMessages([
                'ends_at' => ['Booking duration must be at least 5 minutes.'],
            ]);
        }

        if ($starts->second !== 0 || $ends->second !== 0
            || ($starts->minute % 5) !== 0 || ($ends->minute % 5) !== 0) {
            throw ValidationException::withMessages([
                'starts_at' => ['Start and end times must be aligned to 5-minute intervals.'],
            ]);
        }

        if (!$starts->isSameDay($ends)) {
            throw ValidationException::withMessages([
                'ends_at' => ['Start and end must be on the same calendar day (IST).'],
            ]);
        }

        if ($starts->isSunday()) {
            throw ValidationException::withMessages([
                'starts_at' => ['Bookings cannot be made on Sundays (Office Closed).'],
            ]);
        }

        $dayOpen = $starts->copy()->setTime(10, 0, 0);
        $dayClose = $starts->copy()->setTime(20, 0, 0);

        if ($starts->lt($dayOpen) || $ends->gt($dayClose)) {
            throw ValidationException::withMessages([
                'starts_at' => ['Bookings must be within operating hours 10:00–20:00.'],
            ]);
        }
    }

    /**
     * Half-open overlap: existing [s, e) overlaps candidate [cs, ce) when s < ce AND e > cs.
     * Adjacent slots (10–12 and 12–14) do not overlap.
     *
     * @throws ValidationException
     */
    public function assertNoOverlap(int $roomId, Carbon $startsAt, Carbon $endsAt, ?int $ignoreBookingId = null): void
    {
        $query = Booking::query()
            ->where('room_id', $roomId)
            ->whereIn('status', Booking::BLOCKING_STATUSES)
            ->where('starts_at', '<', $endsAt)
            ->where('ends_at', '>', $startsAt);

        if ($ignoreBookingId !== null) {
            $query->where('id', '!=', $ignoreBookingId);
        }

        $conflict = $query->with('room')->first();

        if ($conflict) {
            $roomName = $conflict->room?->name ?? 'this room';
            $from = $conflict->starts_at?->timezone(self::TIMEZONE)->format('d M Y H:i');
            $to = $conflict->ends_at?->timezone(self::TIMEZONE)->format('d M Y H:i');

            throw ValidationException::withMessages([
                'starts_at' => [
                    "This room is already booked for an overlapping time ({$roomName}: {$from} – {$to}).",
                ],
            ]);
        }
    }
}
