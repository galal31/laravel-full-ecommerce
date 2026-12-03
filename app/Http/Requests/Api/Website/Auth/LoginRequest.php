<?php

namespace App\Http\Requests\Api\Website\Auth;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'max:200'],
            'device_name' => ['nullable', 'string', 'max:255'],
        ];
    }
}
