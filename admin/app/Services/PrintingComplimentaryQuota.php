<?php

namespace App\Services;

use App\Models\AppSetting;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;

class PrintingComplimentaryQuota
{
    /** Fallback default when settings row is missing. */
    public const MONTHLY_PAGES = 50;

    public const TIMEZONE = 'Asia/Kolkata';

    public const ROOM_SLUG = 'printing';

    public function allowancePages(): int
    {
        $pages = AppSetting::getInt(
            AppSetting::KEY_PRINTING_COMPLIMENTARY_PAGES,
            self::MONTHLY_PAGES
        );

        return max(0, $pages);
    }

    /**
     * Sum of complimentary_pages on Printing bookings in the IST calendar month
     * of $around, keyed by account user_id (shared company pool; ignore booked_for).
     */
    public function usedPages(User $account, Carbon $around, ?int $ignoreBookingId = null): int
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

        return (int) $query->sum('complimentary_pages');
    }

    public function remainingPages(User $account, Carbon $around, ?int $ignoreBookingId = null): int
    {
        return max(0, $this->allowancePages() - $this->usedPages($account, $around, $ignoreBookingId));
    }

    /**
     * Allocate free pages from the monthly Printing pool.
     * Partial allocation is allowed; remaining 0 returns 0 (no ValidationException).
     */
    public function allocateComplimentaryPages(
        User $account,
        Room $room,
        int $pages,
        Carbon $around,
        ?int $ignoreBookingId = null,
        bool $wantComplimentary = true
    ): int {
        if ($room->slug !== self::ROOM_SLUG) {
            return 0;
        }

        if ($pages < 1) {
            return 0;
        }

        if (! $wantComplimentary) {
            return 0;
        }

        $remaining = $this->remainingPages($account, $around, $ignoreBookingId);

        return min($pages, $remaining);
    }

    /**
     * @return array{allowance_pages: int, used_pages: int, remaining_pages: int, room: string, period_start: string, period_end: string}
     */
    public function summary(User $account, Carbon $around, ?int $ignoreBookingId = null): array
    {
        $allowance = $this->allowancePages();
        $used = $this->usedPages($account, $around, $ignoreBookingId);
        [$periodStart, $periodEnd] = $this->istMonthPeriodDates($around);

        return [
            'allowance_pages' => $allowance,
            'used_pages' => $used,
            'remaining_pages' => max(0, $allowance - $used),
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
}
