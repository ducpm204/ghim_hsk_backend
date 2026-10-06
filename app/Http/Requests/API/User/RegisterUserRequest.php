<?php

declare(strict_types=1);

namespace App\Http\Requests\API\User;

use App\Http\Requests\ApiFormRequest;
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
                'nullable',
                'email',
                'max:50',
                Rule::unique('users', 'email'),
            ],

            'host' => [
                'sometimes',
                'boolean',
            ],

            'intro' => [
                'sometimes',
                'nullable',
                'string',
            ],

            'profile' => [
                'sometimes',
                'nullable',
                'string',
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
