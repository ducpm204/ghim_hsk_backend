<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\Quiz;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetQuizActionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'quiz' => new QuizResource($this->resource['quiz']),
            'status_code' => $this->resource['status_code'],
        ];
    }
}
