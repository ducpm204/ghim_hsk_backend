<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\Quiz;

use Illuminate\Http\Resources\Json\JsonResource;

final class TakeAnswerResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'takeId' => $this->takeId,
            'questionId' => $this->questionId,
            'answerId' => $this->answerId,
            'active' => $this->active,
        ];
    }
}
