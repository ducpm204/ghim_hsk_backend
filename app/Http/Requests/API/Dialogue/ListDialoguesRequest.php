<?php

declare(strict_types=1);

namespace App\Http\Requests\API\Dialogue;

use App\Http\Requests\API\ApiFormRequest;

final class ListDialoguesRequest extends ApiFormRequest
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
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'hsk_level' => ['sometimes', 'integer', 'between:1,6'],
            'topic_id' => ['sometimes', 'integer', 'min:1'],
            'page' => ['sometimes', 'integer', 'min:1', 'max:10000'],
        ];
    }
}
