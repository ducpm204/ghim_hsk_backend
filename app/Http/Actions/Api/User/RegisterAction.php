<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\User;

use App\Domain\User\UseCase\RegisterUserUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Requests\API\User\RegisterUserRequest;
use App\Http\Resources\Api\User\RegisterActionResource;
use App\Http\Responders\Api\User\RegisterActionResponder;

class RegisterAction extends BaseController
{
    private RegisterUserUseCase $registerUserUseCase;

    private RegisterActionResponder $responder;

    public function __construct(
        RegisterUserUseCase $registerUserUseCase,
        RegisterActionResponder $responder
    ) {
        $this->registerUserUseCase = $registerUserUseCase;
        $this->responder = $responder;
    }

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
    public function __invoke(RegisterUserRequest $request): RegisterActionResource
    {
        $userEntity = $this->registerUserUseCase->__invoke($request);

        return $this->responder->__invoke(userEntity: $userEntity);
    }
}
