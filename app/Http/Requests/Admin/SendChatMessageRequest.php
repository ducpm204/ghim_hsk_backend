<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SendChatMessageRequest extends FormRequest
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
        return [
            'message'         => ['nullable', 'string'],
            'conversation_id' => ['nullable', 'string'],
            'file'            => ['nullable', 'file', 'max:10240'],
            'url'             => ['nullable', 'url'],
        ];
    }
}
