<?php

namespace App\Http\Resources\Api\User;

use App\Enums\StatusCode;
use Illuminate\Http\Resources\Json\JsonResource;

/**
    * @OA\Schema(
    *   schema="LoginActionResource",
    *   type="object",
    *   @OA\Property(
    *       property="status_code",
    *       type="int",
    *       example=200
    *    ),
    *    @OA\Property(
    *       property="token",
    *       type="string",
    *       example=""
    *   ),
    * )
*/

class LoginActionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        return [
            'token' => $this->resource['token'],
            'userInfo' => $this->resource['userInfo'],
            'status_code' => StatusCode::OK,
        ];
    }
}
