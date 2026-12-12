<?php

declare(strict_types=1);

namespace App\Http\Requests\API\User;

use App\Http\Requests\API\ApiFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

class RegisterUserRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_name' => [
                'required',
                'string',
                'min:3',
                'max:255',
                Rule::unique('users', 'user_name'),
            ],

            'first_name' => [
                'sometimes',
                'nullable',
                'string',
                'max:50',
            ],

            'middle_name' => [
                'sometimes',
                'nullable',
                'string',
                'max:50',
            ],

            'last_name' => [
                'sometimes',
                'nullable',
                'string',
                'max:50',
            ],

            'mobile' => [
                'sometimes',
                'nullable',
                'string',
                'max:15',
                Rule::unique('users', 'mobile'),
            ],

            'email' => [
                'required',
                'email',
                'max:50',
                Rule::unique('users', 'email'),
            ],

            'intro' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
            ],

            'profile' => [
                'sometimes',
                'nullable',
                'string',
                'max:65535',
            ],

            'password' => [
                'required',
                'string',
                'min:6',
                'max:255',
            ],
        ];
    }
}
