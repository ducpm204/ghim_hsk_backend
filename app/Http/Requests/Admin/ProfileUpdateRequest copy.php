<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class ProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::guard('admin')->check();
    }

    public function rules(): array
    {
        $user = Auth::guard('admin')->user();

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id . ',id,deleted_at,NULL'],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'old_password' => [
                'nullable',
                'required_with:password',
                function ($attribute, $value, $fail) use ($user) {
                    if ($value && !Hash::check($value, $user->password)) {
                        $fail(__('validation.user.old_password.incorrect'));
                    }
                },
            ],
            'password' => ['nullable', 'required_with:old_password', 'string', 'min:8', 'max:16', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('validation.user.name.required'),
            'name.max' => __('validation.user.name.max'),
            'email.required' => __('validation.user.email.required'),
            'email.max' => __('validation.user.email.max'),
            'email.email' => __('validation.user.email.email'),
            'email.unique' => __('validation.user.email.unique'),
            'old_password.required_with' => __('validation.user.old_password.required'),
            'password.required_with' => __('validation.user.password.required_with_old'),
            'password.min' => __('validation.user.password.min'),
            'password.max' => __('validation.user.password.max'),
            'password.confirmed' => __('validation.user.password_confirmation.confirmed'),
        ];
    }
}
