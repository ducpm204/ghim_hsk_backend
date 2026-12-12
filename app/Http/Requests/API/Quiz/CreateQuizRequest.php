<?php

declare(strict_types=1);

namespace App\Http\Requests\API\Quiz;

use App\Http\Requests\API\ApiFormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

final class CreateQuizRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:75'],
            'topic_id' => ['nullable', 'integer', Rule::exists('topics', 'id')->where('active', true)->whereNull('deleted_at')],
            'summary' => ['nullable', 'string', 'max:75', function (string $attribute, mixed $value, \Closure $fail): void {
                if (strlen($value) > 255) {
                    $fail('The summary must not exceed 255 UTF-8 bytes.');
                }
            }],
            'level' => ['nullable', 'in:HSK0,HSK1,HSK2,HSK3,HSK4,HSK5,HSK6'],
            'questions' => ['required', 'array', 'list', 'min:1', 'max:30'],
            'questions.*' => ['required', 'array:content,answers,correct_answer_index'],
            'questions.*.content' => ['required', 'string', 'max:2000'],
            'questions.*.answers' => ['required', 'array', 'list', 'min:2', 'max:4'],
            'questions.*.answers.*' => ['required', 'array:content'],
            'questions.*.answers.*.content' => ['required', 'string', 'max:500'],
            'questions.*.correct_answer_index' => ['required', 'integer', 'min:0', 'max:3'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }
            foreach ($this->input('questions') as $index => $question) {
                $contents = array_map(fn (array $answer): string => Str::trim($answer['content']), $question['answers']);
                if (count(array_unique($contents, SORT_STRING)) !== count($contents)) {
                    $validator->errors()->add("questions.$index.answers", 'Answer choices must be different within a question.');
                }
                if ($question['correct_answer_index'] >= count($question['answers'])) {
                    $validator->errors()->add("questions.$index.correct_answer_index", 'Choose an existing answer.');
                }
            }
        }];
    }
}
