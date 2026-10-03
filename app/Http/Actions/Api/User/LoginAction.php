<?php

namespace App\Http\Actions\Api\User;

use App\Domain\User\UseCase\LoginUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Requests\API\User\LoginRequest;
use App\Http\Resources\Api\User\LoginActionResource;
use App\Http\Responders\Api\User\LoginActionResponder;

class LoginAction extends BaseController
{
    /**
     * @var LoginUseCase
     */
    private LoginUseCase $loginUseCase;

    /**
     * @var LoginActionResponder
     */
    private LoginActionResponder $responder;

    /**
     * constructor
     * @param LoginUseCase $loginUseCase
     * @param LoginActionResponder $responder
     */
    public function __construct(
        LoginUseCase $loginUseCase,
        LoginActionResponder $responder
    ) {
        $this->loginUseCase = $loginUseCase;
        $this->responder = $responder;
    }


    //api code 1000
    public function __invoke(LoginRequest $request): LoginActionResource
    {
        // Execute useCase
        $authEntity = $this->loginUseCase->__invoke($request);
        // Build response
        return $this->responder->__invoke(authEntity: $authEntity);
    }
}
