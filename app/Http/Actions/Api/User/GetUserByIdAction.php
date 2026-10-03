<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\User;

use App\Domain\User\UseCase\GetUserUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Responders\Api\User\UserCrudResponder;

final class GetUserByIdAction extends BaseController
{
    public function __construct(
        private readonly GetUserUseCase $useCase,
        private readonly UserCrudResponder $responder,
    ) {}

    public function __invoke(int $id)
    {
        return $this->responder->user(($this->useCase)($id));
    }
}
