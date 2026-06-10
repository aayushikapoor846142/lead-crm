<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'status' => 'required|in:present,absent,half_day,leave',
            'notes' => 'nullable|string',
        ];
        
        // Only validate time format if the field is not empty
        if ($this->filled('check_in')) {
            $rules['check_in'] = 'date_format:H:i';
        }
        
        if ($this->filled('check_out')) {
            $rules['check_out'] = 'date_format:H:i';
            if ($this->filled('check_in')) {
                $rules['check_out'] .= '|after:check_in';
            }
        }
        
        return $rules;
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
