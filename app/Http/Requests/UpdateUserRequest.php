<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:users,email,' . $this->user->id,
            'password' => ['nullable', Password::min(8)],
            'phone' => 'nullable|string|max:20',
            'role' => 'sometimes|required|in:admin,manager,employee',
            'is_active' => 'boolean',
        ];
    }
}
