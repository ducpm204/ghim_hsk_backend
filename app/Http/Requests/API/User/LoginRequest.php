<?php

declare(strict_types=1);

namespace App\Http\Requests\API\User;

use App\Http\Requests\API\ApiFormRequest;

class LoginRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'user_name' => 'required|string',
            'password' => 'required|string|min:6|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'user_name.required' => 'Please enter your username.',
            'password.required' => 'Please enter your password.',
            'password.min' => 'Password must be at least 6 characters.',
            'password.max' => 'Password must not exceed 255 characters.',
        ];
    }
}
