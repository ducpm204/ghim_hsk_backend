<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\Quiz;

use App\Models\QuizQuestion;

final class TakeDetailResource extends TakeResource
{
    public function toArray($request): array
    {
        $questions = $this->quiz->questions;
        $selected = $this->answers->keyBy('question_id');
        $completed = $this->finished_at !== null;

        return array_merge(parent::toArray($request), [
            'quiz' => ['id' => $this->quiz->id, 'title' => $this->quiz->title],
            'total_questions' => $questions->count(),
            'answered_count' => $questions->filter(fn (QuizQuestion $q): bool => $selected->has($q->id))->count(),
            'correct_count' => $completed ? $questions->filter(fn (QuizQuestion $q): bool => $q->answers->contains(fn ($a): bool => $a->correct && $a->id === $selected->get($q->id)?->answer_id))->count() : 0,
            'max_score' => $questions->sum('score'),
            'questions' => $this->when(! $request->routeIs('quiz.takes.index'), fn () => $questions->map(fn (QuizQuestion $q): array => [
                'id' => $q->id, 'content' => $q->content, 'score' => $q->score,
                'answers' => $q->answers->map(fn ($a): array => ['id' => $a->id, 'content' => $a->content])->values(),
                'selected_answer_id' => $selected->get($q->id)?->answer_id,
                'correct_answer_id' => $completed ? $q->answers->firstWhere('correct', true)?->id : null,
            ])->values()),
        ]);
    }
}
