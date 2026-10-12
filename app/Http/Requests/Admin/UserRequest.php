<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $isStore = $this->routeIs('admin.users.store');
        
        $emailRule = Rule::unique('users')->whereNull('deleted_at');
        if (!$isStore) {
            $user = $this->route('user');
            $userId = $user instanceof \App\Models\User ? $user->id : $user;
            $emailRule->ignore($userId);
        }

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', $emailRule],
            'password' => [$isStore ? 'required' : 'nullable', 'string', 'min:8', 'max:16'],
            'role' => ['required', 'string', Rule::in(['admin', 'editor', 'user'])],
            'status' => ['required', 'string', Rule::in(['active', 'suspended', 'pending'])],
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
            'name.required' => __('validation.user.name.required'),
            'name.max' => __('validation.user.name.max'),
            'email.required' => __('validation.user.email.required'),
            'email.max' => __('validation.user.email.max'),
            'email.email' => __('validation.user.email.email'),
            'email.unique' => __('validation.user.email.unique'),
            'password.required' => __('validation.user.password.required'),
            'password.min' => __('validation.user.password.min'),
            'password.max' => __('validation.user.password.max'),
        ];
    }
}
