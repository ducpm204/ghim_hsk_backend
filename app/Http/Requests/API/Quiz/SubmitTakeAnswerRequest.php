<?php

declare(strict_types=1);

namespace App\Http\Requests\API\Quiz;

use App\Http\Requests\API\ApiFormRequest;

final class SubmitTakeAnswerRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'question_id' => ['required', 'integer', 'exists:quiz_question,id'],
            'answer_id' => ['required', 'integer', 'exists:quiz_answer,id'],
        ];
    }
}
