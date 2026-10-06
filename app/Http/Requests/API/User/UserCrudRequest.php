<?php

declare(strict_types=1);

namespace App\Http\Requests\API\User;

use App\Http\Requests\ApiFormRequest;
use Illuminate\Validation\Rule;

final class UserCrudRequest extends ApiFormRequest
{
    public function rules(): array
    {
        $userId = $this->route('id');
        $isCreate = $this->isMethod('POST');

        return [
            'user_name' => [$isCreate ? 'required' : 'sometimes', 'string', 'min:3', 'max:255', Rule::unique('users', 'user_name')->ignore($userId)],
            'first_name' => ['sometimes', 'nullable', 'string', 'max:50'],
            'middle_name' => ['sometimes', 'nullable', 'string', 'max:50'],
            'last_name' => ['sometimes', 'nullable', 'string', 'max:50'],
            'mobile' => ['sometimes', 'nullable', 'string', 'max:15', Rule::unique('users', 'mobile')->ignore($userId)],
            'email' => [$isCreate ? 'required' : 'sometimes', 'nullable', 'email', 'max:50', Rule::unique('users', 'email')->ignore($userId)],
            'host' => ['sometimes', 'boolean'],
            'intro' => ['sometimes', 'nullable', 'string'],
            'profile' => ['sometimes', 'nullable', 'string'],
            'password' => [$isCreate ? 'required' : 'sometimes', 'string', 'min:6', 'max:255'],
        ];
    }
}
