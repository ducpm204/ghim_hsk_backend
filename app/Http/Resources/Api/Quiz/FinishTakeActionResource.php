<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\Quiz;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FinishTakeActionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'take' => new TakeDetailResource($this->resource['take']),
            'status_code' => $this->resource['status_code'],
        ];
    }
}
