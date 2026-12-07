<?php

namespace App\Services;

use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class BookingBookedForResolver
{
    /**
     * Resolve booked-for fields for individual or business accounts.
     *
     * Business: Company (null team_member_id) or a valid team member id.
     * Individual: self only; team_member_id is rejected.
     *
     * @return array{booked_for_name: ?string, team_member_id: ?int}
     */
    public function resolve(User $user, ?string $bookedForName, mixed $teamMemberId): array
    {
        $memberId = $teamMemberId === '' || $teamMemberId === null
            ? null
            : (int) $teamMemberId;

        if (($user->account_type ?? 'individual') !== 'business') {
            if ($memberId !== null) {
                throw ValidationException::withMessages([
                    'team_member_id' => ['Team member booking is only available for business accounts.'],
                ]);
            }

            return [
                'booked_for_name' => $bookedForName ?: $user->name,
                'team_member_id' => null,
            ];
        }

        if ($memberId !== null) {
            $member = TeamMember::query()
                ->where('company_user_id', $user->id)
                ->where('id', $memberId)
                ->first();

            if (! $member) {
                throw ValidationException::withMessages([
                    'team_member_id' => ['Selected team member is invalid for this business account.'],
                ]);
            }

            $memberName = trim((string) $member->name);
            if ($memberName === '') {
                throw ValidationException::withMessages([
                    'team_member_id' => ['Selected team member does not have a name.'],
                ]);
            }

            return [
                'booked_for_name' => $bookedForName ?: $memberName,
                'team_member_id' => $member->id,
            ];
        }

        return [
            'booked_for_name' => $bookedForName ?: $user->name,
            'team_member_id' => null,
        ];
    }
}
