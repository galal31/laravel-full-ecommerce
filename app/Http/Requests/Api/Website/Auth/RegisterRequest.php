<?php

namespace App\Http\Requests\Api\Website\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:16'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'country_id' => [
                'required',
                'integer',
                Rule::exists('countries', 'id')->where('status', 1),
            ],
            'governorate_id' => [
                'required',
                'integer',
                Rule::exists('governorates', 'id')->where(function ($query) {
                    $query->where('country_id', $this->input('country_id'))
                        ->where('status', 1);
                }),
            ],
            'city_id' => [
                'required',
                'integer',
                Rule::exists('cities', 'id')->where(function ($query) {
                    $query->where('governorate_id', $this->input('governorate_id'))
                        ->where('status', 1);
                }),
            ],
            'terms_accepted' => ['accepted'],
            'device_name' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => __('users.name'),
            'email' => __('users.email'),
            'phone' => __('website.checkout_phone'),
            'password' => __('users.password'),
            'country_id' => __('users.country'),
            'governorate_id' => __('users.governorate'),
            'city_id' => __('users.city'),
        ];
    }
}
