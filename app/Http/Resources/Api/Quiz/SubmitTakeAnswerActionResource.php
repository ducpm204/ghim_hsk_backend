<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\Quiz;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubmitTakeAnswerActionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'take_answer' => new TakeAnswerResource($this->resource['take_answer']),
            'status_code' => $this->resource['status_code'],
        ];
    }
}
