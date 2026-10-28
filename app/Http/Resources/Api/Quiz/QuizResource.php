<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\Quiz;

use Illuminate\Http\Resources\Json\JsonResource;

final class QuizResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id, 'title' => $this->title, 'summary' => $this->summary,
            'host' => ['id' => $this->host->id, 'user_name' => $this->host->user_name],
            'topic' => $this->topic?->only(['id', 'name', 'slug']),
            'questions_count' => (int) $this->questions_count, 'score' => $this->score,
            'level' => $this->metas->firstWhere('key', 'level')?->content,
            'hsk_version' => $this->metas->firstWhere('key', 'hsk_version')?->content ?? '2.0',
            'questions' => $this->whenLoaded('questions', fn () => $this->questions->map(fn ($question): array => [
                'id' => $question->id, 'content' => $question->content, 'score' => $question->score,
                'answers' => $question->answers->map(fn ($answer): array => ['id' => $answer->id, 'content' => $answer->content])->values(),
            ])->values()),
        ];
    }
}
