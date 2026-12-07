<?php

namespace App\Support;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class MemberMembershipFields
{
    public const TIMEZONE = 'Asia/Kolkata';

    /**
     * @return array<string, mixed>
     */
    public static function rules(): array
    {
        return [
            'joining_date' => ['nullable', 'date'],
            'last_date' => ['nullable', 'date'],
            'rent_amount' => ['nullable', 'numeric', 'min:0'],
            'auto_rent_gst' => ['nullable', 'boolean'],
        ];
    }

    public static function today(): Carbon
    {
        return Carbon::now(self::TIMEZONE)->startOfDay();
    }

    /**
     * Normalize and validate membership billing fields on create/update.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    public static function apply(array $validated, ?User $existing = null, bool $isCreate = false): array
    {
        $today = self::today();

        if ($isCreate && empty($validated['joining_date'])) {
            $validated['joining_date'] = $today->toDateString();
        }

        if (array_key_exists('rent_amount', $validated) && $validated['rent_amount'] === '') {
            $validated['rent_amount'] = null;
        }

        if (array_key_exists('last_date', $validated) && $validated['last_date'] === '') {
            $validated['last_date'] = null;
        }

        if (array_key_exists('joining_date', $validated) && $validated['joining_date'] === '') {
            $validated['joining_date'] = $isCreate ? $today->toDateString() : null;
        }

        if (array_key_exists('auto_rent_gst', $validated)) {
            $validated['auto_rent_gst'] = filter_var($validated['auto_rent_gst'], FILTER_VALIDATE_BOOLEAN);
        }

        $joining = null;
        if (! empty($validated['joining_date'])) {
            $joining = Carbon::createFromFormat('Y-m-d', Carbon::parse($validated['joining_date'])->toDateString(), self::TIMEZONE)->startOfDay();
        } elseif ($existing?->joining_date) {
            $joining = Carbon::createFromFormat('Y-m-d', Carbon::parse($existing->joining_date)->toDateString(), self::TIMEZONE)->startOfDay();
        }

        $createdFloor = $existing
            ? Carbon::createFromFormat(
                'Y-m-d',
                Carbon::parse($existing->created_at)->timezone(self::TIMEZONE)->toDateString(),
                self::TIMEZONE
            )->startOfDay()
            : $today->copy();

        if ($joining && $joining->lt($createdFloor)) {
            throw ValidationException::withMessages([
                'joining_date' => ['Joining date cannot be before the member created date.'],
            ]);
        }

        $last = null;
        if (array_key_exists('last_date', $validated)) {
            if ($validated['last_date'] !== null) {
                $last = Carbon::createFromFormat('Y-m-d', Carbon::parse($validated['last_date'])->toDateString(), self::TIMEZONE)->startOfDay();
            }
        } elseif ($existing?->last_date && ! array_key_exists('last_date', $validated)) {
            $last = Carbon::createFromFormat('Y-m-d', Carbon::parse($existing->last_date)->toDateString(), self::TIMEZONE)->startOfDay();
        }

        if ($last) {
            $joinForCompare = $joining;
            if (! $joinForCompare && $isCreate) {
                $joinForCompare = $today->copy();
            }
            if ($joinForCompare && $last->lt($joinForCompare)) {
                throw ValidationException::withMessages([
                    'last_date' => ['Last date cannot be before the joining date.'],
                ]);
            }

            // Only enforce "not past" when the client is setting/changing last_date.
            if (array_key_exists('last_date', $validated) && $validated['last_date'] !== null && $last->lt($today)) {
                throw ValidationException::withMessages([
                    'last_date' => ['Last date cannot be in the past.'],
                ]);
            }
        }

        return $validated;
    }
}
