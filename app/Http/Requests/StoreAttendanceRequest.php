<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i' . ($this->check_in ? '|after:check_in' : ''),
            'status' => 'required|in:present,absent,half_day,leave',
            'notes' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'check_in.date_format' => 'The check in time must be in HH:MM format (e.g., 09:00).',
            'check_out.date_format' => 'The check out time must be in HH:MM format (e.g., 18:00).',
            'check_out.after' => 'The check out time must be after check in time.',
        ];
    }
}
