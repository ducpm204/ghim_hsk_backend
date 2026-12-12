<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\Dialogue;

use App\Enums\StatusCode;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetDialogueActionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        if ($this->resource['status_code'] === StatusCode::NOT_FOUND) {
            return ['message' => 'Dialogue not found.', 'status_code' => StatusCode::NOT_FOUND];
        }

        return [
            'dialogue' => new DialogueLessonResource($this->resource['dialogue']),
            'status_code' => $this->resource['status_code'],
        ];
    }

    public function withResponse(Request $request, JsonResponse $response): void
    {
        $response->setStatusCode($this->resource['status_code']);
    }
}
