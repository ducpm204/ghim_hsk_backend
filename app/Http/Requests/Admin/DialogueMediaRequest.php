<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class DialogueMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'kind' => ['required', 'in:cover,thumbnail,full,line'],
            'line_id' => ['required_if:kind,line', 'prohibited_unless:kind,line', 'nullable', 'integer'],
            'file' => in_array($this->input('kind'), ['cover', 'thumbnail'], true)
                ? ['required', 'image', 'mimes:webp', 'max:4096']
                : ['required', 'file', 'mimetypes:audio/mpeg,audio/mp3', 'extensions:mp3', 'max:12288'],
        ];
    }
}
