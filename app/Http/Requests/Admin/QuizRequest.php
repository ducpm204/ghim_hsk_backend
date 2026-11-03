<?php

namespace App\Http\Requests\Admin;

use App\Models\Quiz;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class QuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    public function rules(): array
    {
        $quiz = $this->route('quiz');
        $questionsLocked = $quiz instanceof Quiz && $quiz->takes()->withTrashed()->exists();
        $currentTopicId = $quiz instanceof Quiz ? $quiz->topic_id : null;
        $currentHostId = $quiz instanceof Quiz ? $quiz->host_id : null;

        return [
            'host_id' => ['present', 'nullable', 'integer', Rule::exists('users', 'id')->where(fn ($query) => $query->whereNull('deleted_at')->orWhere('id', $currentHostId))],
            'topic_id' => ['nullable', 'integer', Rule::exists('topics', 'id')->whereNull('deleted_at')->where(fn ($query) => $query->where('active', true)->orWhere('id', $currentTopicId))],
            'title' => ['required', 'string', 'max:75'],
            'meta_title' => ['nullable', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:100', 'regex:/^[a-zA-Z0-9_-]+$/', Rule::unique('quiz', 'slug')->ignore($quiz instanceof Quiz ? $quiz : null)],
            'summary' => ['bail', 'nullable', 'string', 'max:255', function (string $attribute, mixed $value, Closure $fail): void {
                if (strlen($value) > 255) {
                    $fail(__('validation.max.string', ['attribute' => $attribute, 'max' => '255 UTF-8 bytes']));
                }
            }],
            'type' => ['required', 'integer', 'between:0,32767'],
            'published' => ['required', 'boolean'],
            'starts_at' => ['nullable', 'date_format:Y-m-d\TH:i:s'],
            'ends_at' => ['nullable', 'date_format:Y-m-d\TH:i:s', Rule::when($this->filled('starts_at'), 'after_or_equal:starts_at')],
            'content' => ['nullable', 'string', 'max:16000'],
            'level' => ['nullable', Rule::in(['HSK1', 'HSK2', 'HSK3', 'HSK4', 'HSK5', 'HSK6', 'HSK7-9'])],
            'hsk_version' => ['required', Rule::in(['2.0', '2026'])],
            'questions' => [$questionsLocked ? 'prohibited' : 'present', 'array', 'list', 'max:100'],
            'questions.*' => ['array:id,content,active,score,answers'],
            'questions.*.id' => ['nullable', 'integer', 'distinct'],
            'questions.*.content' => ['required', 'string', 'max:2000'],
            'questions.*.active' => ['required', 'boolean'],
            'questions.*.score' => ['required', 'integer', 'between:1,32767'],
            'questions.*.answers' => ['required', 'array', 'list', 'min:2', 'max:4'],
            'questions.*.answers.*' => ['array:id,content,correct'],
            'questions.*.answers.*.id' => ['nullable', 'integer', 'distinct'],
            'questions.*.answers.*.content' => ['required', 'string', 'max:500'],
            'questions.*.answers.*.correct' => ['required', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        foreach (['starts_at', 'ends_at'] as $field) {
            $value = $this->input($field);
            if (is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $value)) {
                $this->merge([$field => $value.':00']);
            }
        }
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }
            $quiz = $this->route('quiz');
            $questions = $this->input('questions');
            if ($questions === null && ! $this->boolean('published')) {
                return;
            }
            $existing = $quiz instanceof Quiz ? $quiz->questions()->with('answers')->get()->keyBy('id') : collect();
            if ($questions === null) {
                $questions = $existing->toArray();
            }
            $activeCount = 0;
            $score = 0;
            foreach ($questions as $index => $question) {
                $id = $question['id'] ?? null;
                if ($this->has('questions') && $id && ! $existing->has($id)) {
                    $validator->errors()->add("questions.$index.id", __('admin::quiz.question_owner'));
                }
                foreach ($question['answers'] as $answerIndex => $answer) {
                    if ($this->has('questions') && ! empty($answer['id']) && ! $existing->get($id)?->answers->contains('id', $answer['id'])) {
                        $validator->errors()->add("questions.$index.answers.$answerIndex.id", __('admin::quiz.answer_owner'));
                    }
                }
                if (! $question['active']) {
                    continue;
                }
                $activeCount++;
                $score += $question['score'];
                $answers = array_values(array_filter($question['answers'], fn (array $answer): bool => $answer['active'] ?? true));
                $contents = array_map(fn (array $answer): string => Str::trim($answer['content']), $answers);
                $correctCount = count(array_filter($answers, fn (array $answer): bool => (bool) $answer['correct']));
                if (count($answers) < 2 || count($answers) > 4
                    || $correctCount !== 1
                    || count(array_unique($contents)) !== count($contents)
                    || $question['score'] < 1) {
                    $validator->errors()->add("questions.$index.answers", __('admin::quiz.invalid_answers'));
                }
            }
            if ($score > 32767) {
                $validator->errors()->add('questions', __('admin::quiz.score_limit'));
            }
            if ($this->boolean('published') && ($activeCount === 0 || ($quiz instanceof Quiz && $quiz->archived_at))) {
                $validator->errors()->add('published', __('admin::quiz.publish_invalid'));
            }
        }];
    }
}
