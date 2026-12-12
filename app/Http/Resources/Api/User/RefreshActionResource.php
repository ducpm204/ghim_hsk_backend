<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\User;

use App\Enums\StatusCode;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RefreshActionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'token' => $this->resource['token'],
            'userInfo' => $this->resource['userInfo'],
            'status_code' => StatusCode::OK,
        ];
    }
}
