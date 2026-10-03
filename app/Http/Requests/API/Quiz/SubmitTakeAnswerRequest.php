<?php

declare(strict_types=1);

namespace App\Http\Requests\API\Quiz;

use App\Http\Requests\ApiFormRequest;

final class SubmitTakeAnswerRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'questionId' => ['required', 'integer', 'exists:quiz_question,id'],
            'answerId' => ['required', 'integer', 'exists:quiz_answer,id'],
        ];
    }
}
