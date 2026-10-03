<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\User;

use App\Domain\User\UseCase\CreateUserUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Requests\API\User\UserCrudRequest;
use App\Http\Responders\Api\User\UserCrudResponder;

final class CreateUserAction extends BaseController
{
    public function __construct(
        private readonly CreateUserUseCase $useCase,
        private readonly UserCrudResponder $responder,
    ) {}

    public function __invoke(UserCrudRequest $request)
    {
        return $this->responder->user(($this->useCase)($request));
    }
}
