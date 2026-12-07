<?php

namespace App\Http\Requests;

use App\Models\Booking;
use App\Models\Room;
use App\Services\PrintingComplimentaryQuota;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateBookingRequest extends FormRequest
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
        return [
            'user_id' => ['sometimes', 'required', 'integer', Rule::exists('users', 'id')->whereNull('deleted_at')],
            'room_id' => ['sometimes', 'required', 'integer', 'exists:rooms,id'],
            'mode' => ['sometimes', 'required', Rule::in([
                Booking::MODE_FULL_DAY,
                Booking::MODE_TIME_SLOT,
                Booking::MODE_PAGE_USAGE,
            ])],
            'date' => ['nullable', 'date_format:Y-m-d'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date'],
            'pages' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'notes' => ['nullable', 'string', 'max:5000'],
            'booked_for_name' => ['nullable', 'string', 'max:255'],
            'team_member_id' => ['nullable', 'integer', Rule::exists('team_members', 'id')->whereNull('deleted_at')],
            'is_complimentary' => ['sometimes', 'boolean'],
            'status' => ['sometimes', 'required', Rule::in([
                Booking::STATUS_PENDING,
                Booking::STATUS_CONFIRMED,
                Booking::STATUS_CANCELLED,
                Booking::STATUS_COMPLETED,
            ])],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            /** @var Booking|null $booking */
            $booking = $this->route('booking');
            $roomId = $this->input('room_id', $booking?->room_id);
            if (! $roomId) {
                return;
            }

            $room = Room::query()->find($roomId);
            if (! $room) {
                return;
            }

            $mode = $this->input('mode', $booking?->mode);
            $isPrinting = $room->slug === PrintingComplimentaryQuota::ROOM_SLUG;
            $touchesSchedule = $this->hasAny(['mode', 'date', 'starts_at', 'ends_at', 'room_id', 'pages']);

            if ($isPrinting) {
                if ($this->has('mode') && $mode !== Booking::MODE_PAGE_USAGE) {
                    $validator->errors()->add('mode', 'Printing bookings must use page_usage mode.');
                }
                if ($touchesSchedule && $mode === Booking::MODE_PAGE_USAGE) {
                    $date = $this->input('date');
                    if ($date === null && ! $booking) {
                        $validator->errors()->add('date', 'A date is required for printing usage.');
                    }
                    $pages = $this->input('pages', $booking?->pages);
                    if ($pages === null || $pages === '') {
                        $validator->errors()->add('pages', 'Pages are required for printing usage.');
                    }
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
            }
        });
    }
}
