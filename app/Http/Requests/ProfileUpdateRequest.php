<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        $userId = $this->user()->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class, 'email')->ignore($userId),
            ],

            'username' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique(User::class, 'username')->ignore($userId),
            ],
            'phone' => ['nullable', 'numeric'],
            'dob' => ['nullable', 'date'],
            'gender' => ['nullable', 'string', Rule::in(['Male', 'Female', 'Other'])],
            'address' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }
}
