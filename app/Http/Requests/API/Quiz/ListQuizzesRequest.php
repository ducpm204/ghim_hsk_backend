<?php

declare(strict_types=1);

namespace App\Http\Requests\API\Quiz;

use App\Http\Requests\API\ApiFormRequest;
use Illuminate\Validation\Rule;

final class ListQuizzesRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'topic_id' => ['nullable', 'integer', Rule::exists('topics', 'id')->whereNull('deleted_at')],
            'level' => ['nullable', 'in:HSK0,HSK1,HSK2,HSK3,HSK4,HSK5,HSK6'],
            'hsk_version' => ['sometimes', 'in:2.0,2026'],
            'mine' => ['sometimes', 'boolean'],
            'common' => ['sometimes', 'boolean'],
            'page' => ['sometimes', 'integer', 'min:1', 'max:10000'],
        ];
    }
}
