<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\Quiz;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ListTopicsActionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'topics' => TopicResource::collection($this->resource['topics']),
            'status_code' => $this->resource['status_code'],
        ];
    }
}
