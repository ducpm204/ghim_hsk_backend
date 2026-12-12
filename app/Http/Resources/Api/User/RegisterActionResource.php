<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\User;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RegisterActionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'user' => $this->resource['user']->only([
                'id', 'user_name', 'first_name', 'middle_name', 'last_name', 'mobile',
                'email', 'host', 'last_login', 'intro', 'profile', 'created_at', 'updated_at', 'deleted_at',
            ]),
            'status_code' => $this->resource['status_code'],
        ];
    }

    public function withResponse(Request $request, JsonResponse $response): void
    {
        $response->setStatusCode($this->resource['status_code']);
    }
}
