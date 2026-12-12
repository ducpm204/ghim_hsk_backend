<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\User;

use App\Enums\StatusCode;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LogoutActionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'message' => $this->resource['message'],
            'status_code' => StatusCode::OK,
        ];
    }
}
