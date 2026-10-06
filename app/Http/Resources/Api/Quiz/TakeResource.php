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
            'user_id' => $this->user_id,
            'quiz_id' => $this->quiz_id,
            'status' => $this->status,
            'score' => $this->score,
            'published' => $this->published,
            'started_at' => $this->started_at,
            'finished_at' => $this->finished_at,
        ];
    }
}
