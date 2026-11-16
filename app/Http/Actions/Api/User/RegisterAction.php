<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\User;

use App\Domain\User\UseCase\RegisterUserUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Requests\API\User\RegisterUserRequest;
use App\Http\Responders\Api\User\UserResponder;
use Illuminate\Http\JsonResponse;

final class RegisterAction extends BaseController
{
    public function __construct(
        private readonly RegisterUserUseCase $useCase,
        private readonly UserResponder $responder,
    ) {}

    /**
     * @OA\Post(
     *     path="/auth/register",
     *     tags={"Auth"},
     *     summary="Create an account",
     *     operationId="register",
     *     security={},
     *
     *     @OA\RequestBody(required=true, @OA\JsonContent(ref="#/components/schemas/RegisterRequest")),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Rate limit exceeded (status_code 429) or registration error.",
     *
     *         @OA\JsonContent(ref="#/components/schemas/ApiError")
     *     ),
     *
     *     @OA\Response(
     *         response=201,
     *         description="Account created",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UserResponse")
     *     ),
     *
     *     @OA\Response(response=422, ref="#/components/responses/ValidationError")
     * )
     */
    public function __invoke(RegisterUserRequest $request): JsonResponse
    {
        return $this->responder->user(($this->useCase)($request))->response()->setStatusCode(201);
    }
}
