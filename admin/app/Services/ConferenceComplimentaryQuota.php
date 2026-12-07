<?php

namespace App\Services;

use App\Models\AppSetting;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;

class ConferenceComplimentaryQuota
{
    /** Fallback default when settings row is missing. */
    public const MONTHLY_MINUTES = 120;

    public const TIMEZONE = 'Asia/Kolkata';

    public const ROOM_SLUG = 'conference';

    public function allowanceMinutes(): int
    {
        $minutes = AppSetting::getInt(
            AppSetting::KEY_CONFERENCE_COMPLIMENTARY_MINUTES,
            self::MONTHLY_MINUTES
        );

        return max(0, $minutes);
    }

    /**
     * Sum of complimentary_minutes on Conference bookings (any mode) in the IST
     * calendar month of $around, keyed by account user_id (shared company pool; ignore booked_for).
     */
    public function usedMinutes(User $account, Carbon $around, ?int $ignoreBookingId = null): int
    {
        [$monthStartUtc, $monthEndExclusiveUtc] = $this->istMonthBoundsUtc($around);

        $query = Booking::query()
            ->where('user_id', $account->id)
            ->whereIn('status', Booking::BLOCKING_STATUSES)
            ->where('starts_at', '>=', $monthStartUtc)
            ->where('starts_at', '<', $monthEndExclusiveUtc)
            ->whereHas('room', fn ($q) => $q->where('slug', self::ROOM_SLUG));

        if ($ignoreBookingId !== null) {
            $query->where('id', '!=', $ignoreBookingId);
        }

        return (int) $query->sum('complimentary_minutes');
    }

    public function remainingMinutes(User $account, Carbon $around, ?int $ignoreBookingId = null): int
    {
        return max(0, $this->allowanceMinutes() - $this->usedMinutes($account, $around, $ignoreBookingId));
    }

    /**
     * Allocate free minutes from the monthly Conference pool for time_slot or full_day.
     * Partial allocation is allowed; remaining 0 returns 0 (no ValidationException).
     */
    public function allocateComplimentaryMinutes(
        User $account,
        Room $room,
        string $mode,
        Carbon $startsAt,
        Carbon $endsAt,
        ?int $ignoreBookingId = null,
        bool $wantComplimentary = true
    ): int {
        if ($room->slug !== self::ROOM_SLUG) {
            return 0;
        }

        if ($mode !== Booking::MODE_TIME_SLOT && $mode !== Booking::MODE_FULL_DAY) {
            return 0;
        }

        if (! $wantComplimentary) {
            return 0;
        }

        $duration = $this->durationMinutes($startsAt, $endsAt);
        $remaining = $this->remainingMinutes($account, $startsAt, $ignoreBookingId);

        return min($duration, $remaining);
    }

    /**
     * @return array{allowance_minutes: int, used_minutes: int, remaining_minutes: int, room: string, period_start: string, period_end: string}
     */
    public function summary(User $account, Carbon $around, ?int $ignoreBookingId = null): array
    {
        $allowance = $this->allowanceMinutes();
        $used = $this->usedMinutes($account, $around, $ignoreBookingId);
        [$periodStart, $periodEnd] = $this->istMonthPeriodDates($around);

        return [
            'allowance_minutes' => $allowance,
            'used_minutes' => $used,
            'remaining_minutes' => max(0, $allowance - $used),
            'room' => self::ROOM_SLUG,
            'period_start' => $periodStart,
            'period_end' => $periodEnd,
        ];
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function istMonthPeriodDates(Carbon $around): array
    {
        $monthStartIst = $around->copy()->timezone(self::TIMEZONE)->startOfMonth();
        $monthEndIst = $monthStartIst->copy()->endOfMonth();

        return [
            $monthStartIst->format('Y-m-d'),
            $monthEndIst->format('Y-m-d'),
        ];
    }

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    private function istMonthBoundsUtc(Carbon $around): array
    {
        $monthStartIst = $around->copy()->timezone(self::TIMEZONE)->startOfMonth();

        return [
            $monthStartIst->copy()->utc(),
            $monthStartIst->copy()->addMonth()->utc(),
        ];
    }

    private function durationMinutes(Carbon $startsAt, Carbon $endsAt): int
    {
        return (int) $startsAt->copy()->diffInMinutes($endsAt);
    }
}
