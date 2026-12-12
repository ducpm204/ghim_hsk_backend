<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\Quiz;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StartTakeActionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'take' => new TakeResource($this->resource['take']),
            'status_code' => $this->resource['status_code'],
        ];
    }

    public function withResponse(Request $request, JsonResponse $response): void
    {
        $response->setStatusCode($this->resource['status_code']);
    }
}
