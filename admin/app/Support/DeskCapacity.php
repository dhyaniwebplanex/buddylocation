<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Validation\ValidationException;

class DeskCapacity
{
    public const MIN = 1;

    public const MAX = 20;

    /**
     * Normalize a raw desk_count value to an int 1–20, or null for non-business.
     */
    public static function normalize(mixed $value, bool $forBusiness = true): ?int
    {
        if (! $forBusiness) {
            return null;
        }

        if ($value === null || $value === '') {
            return self::MIN;
        }

        $raw = trim((string) $value);

        if ($raw === '6-10') {
            return 10;
        }
        if ($raw === '10+') {
            return 20;
        }

        if (is_numeric($raw) && (string) (int) $raw === (string) (int) (float) $raw) {
            $n = (int) $raw;
            if ($n < self::MIN) {
                return self::MIN;
            }
            if ($n > self::MAX) {
                return self::MAX;
            }

            return $n;
        }

        return self::MIN;
    }

    /**
     * Storeable string form for users.desk_count (business only).
     */
    public static function toStorage(?int $capacity, bool $forBusiness = true): ?string
    {
        if (! $forBusiness || $capacity === null) {
            return null;
        }

        return (string) max(self::MIN, min(self::MAX, $capacity));
    }

    /**
     * Count how many additional_members entries would create a team member row.
     *
     * @param  list<mixed>  $members
     */
    public static function countCreatableMembers(array $members): int
    {
        $count = 0;
        foreach ($members as $member) {
            if (! is_array($member)) {
                continue;
            }
            $name = trim((string) ($member['name'] ?? ''));
            $email = trim((string) ($member['email'] ?? ''));
            $phone = trim((string) ($member['phone'] ?? ''));
            if ($name === '' && $email === '' && $phone === '') {
                continue;
            }
            $count++;
        }

        return $count;
    }

    /**
     * @throws ValidationException
     */
    public static function assertCanAdd(User $user, int $adding): void
    {
        if ($adding <= 0) {
            return;
        }

        if (($user->account_type ?? 'individual') !== 'business') {
            throw ValidationException::withMessages([
                'account_type' => ['Team members are only available for business accounts.'],
            ]);
        }

        $capacity = $user->deskCapacity();
        $current = $user->activeTeamMemberCount();
        $remaining = max(0, $capacity - $current);

        if ($current + $adding > $capacity) {
            throw ValidationException::withMessages([
                'team_members' => [
                    "Cannot add {$adding} team member(s): {$current} of {$capacity} seats are in use ({$remaining} remaining). Increase desk count or remove members first.",
                ],
            ]);
        }
    }

    /**
     * Business accounts must have exactly desk_count active team members (company user is not a seat).
     *
     * @throws ValidationException
     */
    public static function assertExactFill(User $user): void
    {
        if (($user->account_type ?? 'individual') !== 'business') {
            return;
        }

        $capacity = $user->deskCapacity() ?? self::MIN;
        $current = $user->activeTeamMemberCount();

        if ($current !== $capacity) {
            throw ValidationException::withMessages([
                'team_members' => [
                    "Exact desk fill required: {$current} of {$capacity} seats are filled. Add or remove team members until seats match desk count.",
                ],
            ]);
        }
    }

    /**
     * On business create, creatable additional_members must equal desk capacity.
     *
     * @param  list<mixed>  $members
     *
     * @throws ValidationException
     */
    public static function assertCreateMembersMatchCapacity(int $capacity, array $members): void
    {
        $adding = self::countCreatableMembers($members);
        $cap = max(self::MIN, min(self::MAX, $capacity));

        if ($adding !== $cap) {
            throw ValidationException::withMessages([
                'team_members' => [
                    "Business accounts require exactly {$cap} team member(s) to match desk count (got {$adding}). The company contact does not count as a seat.",
                ],
            ]);
        }
    }

    /**
     * @throws ValidationException
     */
    public static function assertDeskCountAllowsMembers(User $user, int $newDeskCount): void
    {
        if (($user->account_type ?? 'individual') !== 'business') {
            return;
        }

        $current = $user->activeTeamMemberCount();
        if ($newDeskCount < $current) {
            throw ValidationException::withMessages([
                'desk_count' => [
                    "Cannot set desk count to {$newDeskCount}: this account has {$current} active team member(s). Remove members first or keep desk count at least {$current}.",
                ],
            ]);
        }
    }
}
