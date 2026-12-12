<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\User;

use App\Domain\User\UseCase\LoginUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Requests\API\User\LoginRequest;
use App\Http\Resources\Api\User\LoginActionResource;
use App\Http\Responders\Api\User\LoginActionResponder;

class LoginAction extends BaseController
{
    private LoginUseCase $loginUseCase;

    private LoginActionResponder $responder;

    public function __construct(
        LoginUseCase $loginUseCase,
        LoginActionResponder $responder
    ) {
        $this->loginUseCase = $loginUseCase;
        $this->responder = $responder;
    }

    /**
     * @OA\Post(
     *     path="/auth/login",
     *     tags={"Auth"},
     *     summary="Sign in",
     *     operationId="login",
     *     security={},
     *
     *     @OA\RequestBody(required=true, @OA\JsonContent(ref="#/components/schemas/LoginRequest")),
     *
     *     @OA\Response(response=200, ref="#/components/responses/TokenResult"),
     *     @OA\Response(response=422, ref="#/components/responses/ValidationError")
     * )
     */
    public function __invoke(LoginRequest $request): LoginActionResource
    {
        $authEntity = $this->loginUseCase->__invoke($request);

        return $this->responder->__invoke(authEntity: $authEntity);
    }
}
