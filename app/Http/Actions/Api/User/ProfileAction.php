<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\User;

use App\Domain\User\UseCase\GetUserUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Resources\Api\User\UserResource;
use App\Http\Responders\Api\User\UserResponder;
use Illuminate\Http\Request;

final class ProfileAction extends BaseController
{
    public function __construct(
        private readonly GetUserUseCase $useCase,
        private readonly UserResponder $responder,
    ) {}

    /**
     * @OA\Get(
     *     path="/auth/profile",
     *     tags={"Auth"},
     *     summary="Get the current user",
     *     operationId="getProfile",
     *
     *     @OA\Response(
     *         response=200,
     *         description="Current user or an API error.",
     *
     *         @OA\JsonContent(
     *             oneOf={
     *
     *                 @OA\Schema(ref="#/components/schemas/UserResponse"),
     *                 @OA\Schema(ref="#/components/schemas/ApiError")
     *             }
     *         )
     *     ),
     *
     *     @OA\Response(response=401, ref="#/components/responses/Unauthorized")
     * )
     */
    public function __invoke(Request $request): UserResource
    {
        return $this->responder->user(($this->useCase)($request->user()->getKey()));
    }
}
