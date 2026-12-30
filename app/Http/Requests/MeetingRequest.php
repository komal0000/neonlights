<?php

namespace App\Http\Requests;

use App\Models\Meeting;
use Illuminate\Validation\Rule;

class MeetingRequest extends EnquiryRequest
{
    public function rules(): array
    {
        return [
            'slot' => ['required', 'string', Rule::in(array_merge(...array_values(Meeting::freeSlots())))],
            ...array_intersect_key(parent::rules(), ['name' => 1, 'phone' => 1]),
            'email' => ['required', 'email', 'max:150'],
            'message' => ['nullable', 'string', 'max:3000'],
        ];
    }

    public function messages(): array
    {
        return [
            ...parent::messages(),
            'slot.required' => 'Choose a day and a time.',
            'slot.in' => 'That time is no longer free. Please choose another.',
        ];
    }
}
