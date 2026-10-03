<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\Quiz;

use Illuminate\Http\Resources\Json\JsonResource;

final class TakeResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'userId' => $this->userId,
            'quizId' => $this->quizId,
            'status' => $this->status,
            'score' => $this->score,
            'published' => $this->published,
            'startedAt' => $this->startedAt,
            'finishedAt' => $this->finishedAt,
        ];
    }
}
