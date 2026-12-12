<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\Quiz;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ListQuizzesActionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $page = $this->resource['quizzes'];

        return [
            'quizzes' => QuizResource::collection($page->items()),
            'meta' => [
                'current_page' => $page->currentPage(),
                'last_page' => $page->lastPage(),
                'total' => $page->total(),
            ],
            'status_code' => $this->resource['status_code'],
        ];
    }
}
