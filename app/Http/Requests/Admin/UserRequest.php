<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $isStore = $this->routeIs('admin.users.store');
        $user = $this->route('user');
        $userId = $user instanceof User ? $user->id : null;

        return [
            'user_name' => ['required', 'string', 'min:3', 'max:255', Rule::unique('users', 'user_name')->ignore($userId)],
            'first_name' => ['nullable', 'string', 'max:50'],
            'middle_name' => ['nullable', 'string', 'max:50'],
            'last_name' => ['nullable', 'string', 'max:50'],
            'mobile' => ['nullable', 'string', 'max:15', Rule::unique('users', 'mobile')->ignore($userId)],
            'email' => ['required', 'string', 'email', 'max:50', Rule::unique('users', 'email')->ignore($userId)],
            'password' => [$isStore ? 'required' : 'nullable', 'string', 'min:8', 'max:255'],
            'host' => ['required', 'boolean'],
            'intro' => ['nullable', 'string', 'max:255'],
            'profile' => ['nullable', 'string', 'max:65535'],
        ];
    }

    /**
     * Get the validation messages in Japanese.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'user_name.required' => __('admin::user.name.required'),
            'user_name.min' => __('admin::user.name.min'),
            'user_name.max' => __('admin::user.name.max'),
            'email.required' => __('admin::user.email.required'),
            'email.max' => __('admin::user.email.max'),
            'email.email' => __('admin::user.email.email'),
            'email.unique' => __('admin::user.email.unique'),
            'password.required' => __('admin::user.password.required'),
            'password.min' => __('admin::user.password.min'),
            'password.max' => __('admin::user.password.max'),
        ];
    }
}
