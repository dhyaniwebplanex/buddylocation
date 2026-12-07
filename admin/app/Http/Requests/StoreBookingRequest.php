<?php

namespace App\Http\Requests;

use App\Models\Booking;
use App\Models\Room;
use App\Services\PrintingComplimentaryQuota;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $userId = $this->input('user_id');

        return [
            'user_id' => ['required', 'integer', Rule::exists('users', 'id')->whereNull('deleted_at')],
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'mode' => ['required', Rule::in([
                Booking::MODE_FULL_DAY,
                Booking::MODE_TIME_SLOT,
                Booking::MODE_PAGE_USAGE,
            ])],
            'date' => ['nullable', 'date_format:Y-m-d'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'pages' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'notes' => ['nullable', 'string', 'max:5000'],
            'booked_for_name' => ['nullable', 'string', 'max:255'],
            'team_member_id' => [
                'nullable',
                'integer',
                Rule::exists('team_members', 'id')
                    ->where(fn ($query) => $query->where('company_user_id', $userId)->whereNull('deleted_at')),
            ],
            'is_complimentary' => ['sometimes', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $roomId = $this->input('room_id');
            if (! $roomId) {
                return;
            }

            $room = Room::query()->find($roomId);
            if (! $room) {
                return;
            }

            $mode = $this->input('mode');
            $isPrinting = $room->slug === PrintingComplimentaryQuota::ROOM_SLUG;

            if ($isPrinting) {
                if ($mode !== Booking::MODE_PAGE_USAGE) {
                    $validator->errors()->add('mode', 'Printing bookings must use page_usage mode.');
                }
                if (! $this->filled('date')) {
                    $validator->errors()->add('date', 'A date is required for printing usage.');
                }
                if (! $this->filled('pages')) {
                    $validator->errors()->add('pages', 'Pages are required for printing usage.');
                }
                if ($this->filled('starts_at') || $this->filled('ends_at')) {
                    $validator->errors()->add('starts_at', 'Time slots are not used for printing.');
                }
            } else {
                if ($mode === Booking::MODE_PAGE_USAGE) {
                    $validator->errors()->add('mode', 'page_usage mode is only valid for the Printing room.');
                }
                if ($this->filled('pages')) {
                    $validator->errors()->add('pages', 'Pages are only valid for the Printing room.');
                }
                if ($mode === Booking::MODE_FULL_DAY && ! $this->filled('date')) {
                    $validator->errors()->add('date', 'A booking date is required for full-day mode.');
                }
                if ($mode === Booking::MODE_TIME_SLOT) {
                    if (! $this->filled('starts_at')) {
                        $validator->errors()->add('starts_at', 'Start time is required for time-slot mode.');
                    }
                    if (! $this->filled('ends_at')) {
                        $validator->errors()->add('ends_at', 'End time is required for time-slot mode.');
                    }
                }
            }
        });
    }
}
