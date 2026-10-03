<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\User;

use App\Domain\User\UseCase\UpdateUserUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Requests\API\User\UserCrudRequest;
use App\Http\Responders\Api\User\UserCrudResponder;

final class UpdateUserAction extends BaseController
{
    public function __construct(
        private readonly UpdateUserUseCase $useCase,
        private readonly UserCrudResponder $responder,
    ) {}

    public function __invoke(UserCrudRequest $request, int $id)
    {
        return $this->responder->user(($this->useCase)($request, $id));
    }
}
