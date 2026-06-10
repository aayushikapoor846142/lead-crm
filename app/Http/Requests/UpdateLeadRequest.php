<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'sometimes|required|string|max:20',
            'company' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'assigned_to' => 'nullable|exists:users,id',
            'status' => 'in:new,contacted,qualified,converted,lost',
            'priority' => 'in:low,medium,high',
            'notes' => 'nullable|string',
            'estimated_value' => 'nullable|numeric|min:0',
            'source' => 'nullable|string|max:255',
        ];
    }
}
