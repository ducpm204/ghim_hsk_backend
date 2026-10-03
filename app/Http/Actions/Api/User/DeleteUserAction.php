<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\User;

use App\Domain\User\UseCase\DeleteUserUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Responders\Api\User\UserCrudResponder;

final class DeleteUserAction extends BaseController
{
    public function __construct(
        private readonly DeleteUserUseCase $useCase,
        private readonly UserCrudResponder $responder,
    ) {}

    public function __invoke(int $id)
    {
        return $this->responder->user(($this->useCase)($id));
    }
}
