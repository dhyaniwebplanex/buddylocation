<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\User;
use App\Support\MemberMembershipFields;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class MemberRentBillingService
{
    /**
     * @return array{start: string, end: string, days: int, month_days: int, amount: string}|null
     */
    public function billableOverlap(Carbon $monthStart, User $user): ?array
    {
        if (! $user->joining_date) {
            return null;
        }

        $tz = MemberMembershipFields::TIMEZONE;
        $monthStart = Carbon::createFromFormat(
            'Y-m-d',
            $monthStart->copy()->timezone($tz)->startOfMonth()->toDateString(),
            $tz
        )->startOfDay();
        $monthEnd = $monthStart->copy()->endOfMonth()->startOfDay();
        $monthDays = (int) $monthStart->daysInMonth;

        // Use Y-m-d strings so UTC-cast Eloquent dates do not shift calendar days in IST.
        $join = Carbon::createFromFormat(
            'Y-m-d',
            Carbon::parse($user->joining_date)->toDateString(),
            $tz
        )->startOfDay();
        $last = $user->last_date
            ? Carbon::createFromFormat(
                'Y-m-d',
                Carbon::parse($user->last_date)->toDateString(),
                $tz
            )->startOfDay()
            : null;

        $periodStart = $join->greaterThan($monthStart) ? $join->copy() : $monthStart->copy();
        $periodEnd = $monthEnd->copy();
        if ($last && $last->lessThan($periodEnd)) {
            $periodEnd = $last->copy();
        }

        if ($periodStart->greaterThan($periodEnd)) {
            return null;
        }

        $days = (int) round($periodStart->diffInDays($periodEnd, false)) + 1;
        if ($days < 1) {
            return null;
        }

        $rent = (float) ($user->rent_amount ?? 0);
        if ($rent <= 0) {
            return null;
        }

        $amount = round($rent * ($days / $monthDays), 2);

        return [
            'start' => $periodStart->toDateString(),
            'end' => $periodEnd->toDateString(),
            'days' => $days,
            'month_days' => $monthDays,
            'amount' => number_format($amount, 2, '.', ''),
        ];
    }

    public function alreadyBilled(User $user, Carbon $month): bool
    {
        $tz = MemberMembershipFields::TIMEZONE;
        $monthStart = $month->copy()->timezone($tz)->startOfMonth()->toDateString();
        $monthEnd = $month->copy()->timezone($tz)->endOfMonth()->toDateString();

        return Transaction::query()
            ->where('user_id', $user->id)
            ->where('type', Transaction::TYPE_RENT)
            ->whereDate('period_start', '>=', $monthStart)
            ->whereDate('period_start', '<=', $monthEnd)
            ->exists();
    }

    public function createMonthlyRent(User $user, Carbon $month): ?Transaction
    {
        $overlap = $this->billableOverlap($month, $user);
        if (! $overlap) {
            return null;
        }

        if ($this->alreadyBilled($user, $month)) {
            return null;
        }

        $label = $month->copy()->timezone(MemberMembershipFields::TIMEZONE)->format('M Y');

        return Transaction::create([
            'user_id' => $user->id,
            'type' => Transaction::TYPE_RENT,
            'gst_enabled' => (bool) $user->auto_rent_gst,
            'amount' => $overlap['amount'],
            'status' => Transaction::STATUS_PENDING,
            'method' => null,
            'paid_at' => null,
            'period_start' => $overlap['start'],
            'period_end' => $overlap['end'],
            'notes' => 'Auto rent — '.$label,
            'documents' => [],
        ]);
    }

    /**
     * @return array{
     *     created: list<array<string, mixed>>,
     *     skipped_duplicate: list<array<string, mixed>>,
     *     skipped_other: list<array<string, mixed>>
     * }
     */
    public function generateForMonth(Carbon $month): array
    {
        $report = [
            'created' => [],
            'skipped_duplicate' => [],
            'skipped_other' => [],
        ];

        /** @var Collection<int, User> $members */
        $members = User::query()
            ->where('role', 'member')
            ->orderBy('id')
            ->get();

        foreach ($members as $user) {
            $row = [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ];

            if (! $user->is_active) {
                $report['skipped_other'][] = $row + ['reason' => 'inactive'];
                continue;
            }

            if ((float) ($user->rent_amount ?? 0) <= 0) {
                $report['skipped_other'][] = $row + ['reason' => 'no_rent'];
                continue;
            }

            if (! $user->joining_date) {
                $report['skipped_other'][] = $row + ['reason' => 'no_joining_date'];
                continue;
            }

            $overlap = $this->billableOverlap($month, $user);
            if (! $overlap) {
                $report['skipped_other'][] = $row + ['reason' => 'no_overlap'];
                continue;
            }

            if ($this->alreadyBilled($user, $month)) {
                $report['skipped_duplicate'][] = $row + [
                    'reason' => 'already_billed',
                    'period_start' => $overlap['start'],
                    'period_end' => $overlap['end'],
                    'amount' => $overlap['amount'],
                ];
                continue;
            }

            $tx = $this->createMonthlyRent($user, $month);
            if ($tx) {
                $report['created'][] = $row + [
                    'transaction_id' => $tx->id,
                    'amount' => (string) $tx->amount,
                    'period_start' => $tx->period_start?->toDateString() ?? $overlap['start'],
                    'period_end' => $tx->period_end?->toDateString() ?? $overlap['end'],
                ];
            }
        }

        return $report;
    }

    /**
     * @return list<array{id: int, name: string, email: string, last_date: string}>
     */
    public function deactivateExpired(): array
    {
        $today = MemberMembershipFields::today()->toDateString();
        $deactivated = [];

        $users = User::query()
            ->where('role', 'member')
            ->where('is_active', true)
            ->whereNotNull('last_date')
            ->whereDate('last_date', '<', $today)
            ->get();

        foreach ($users as $user) {
            $user->update(['is_active' => false]);
            $deactivated[] = [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'last_date' => Carbon::parse($user->last_date)->toDateString(),
            ];
        }

        return $deactivated;
    }
}
