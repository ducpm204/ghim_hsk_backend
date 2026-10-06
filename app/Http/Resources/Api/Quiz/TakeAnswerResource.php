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
            'take_id' => $this->take_id,
            'question_id' => $this->question_id,
            'answer_id' => $this->answer_id,
            'active' => $this->active,
        ];
    }
}
