<?php

namespace App\Http\Requests;

use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreBulkBookingRequest extends FormRequest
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
            'dates' => ['required', 'array', 'min:1'],
            'dates.*' => ['required', 'date_format:Y-m-d', 'distinct'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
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
            if ($roomId) {
                $room = Room::query()->find($roomId);
                if ($room && $room->slug === 'printing') {
                    $validator->errors()->add('room_id', 'Bulk booking is not supported for the Printing room.');
                }
            }

            $dates = $this->input('dates');
            if (! is_array($dates)) {
                return;
            }

            foreach ($dates as $index => $date) {
                if (! is_string($date) || $date === '') {
                    continue;
                }

                try {
                    $parsed = Carbon::createFromFormat('Y-m-d', $date, 'Asia/Kolkata');
                } catch (\Throwable) {
                    continue;
                }

                if ($parsed === false || $parsed->format('Y-m-d') !== $date) {
                    continue;
                }

                if ($parsed->isSunday()) {
                    $validator->errors()->add(
                        "dates.{$index}",
                        'Bookings cannot be made on Sundays (Office Closed).'
                    );
                }
            }
        });
    }
}
