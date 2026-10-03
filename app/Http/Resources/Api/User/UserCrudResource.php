<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\User;

use Illuminate\Http\Resources\Json\JsonResource;

final class UserCrudResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'user' => $this->resource['user'] ?? null,
            'users' => $this->resource['users'] ?? null,
            'status_code' => $this->resource['status_code'],
        ];
    }
}
