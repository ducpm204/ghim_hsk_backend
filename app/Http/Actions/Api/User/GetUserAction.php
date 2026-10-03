<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\User;

use App\Domain\User\UseCase\GetUsersUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Responders\Api\User\UserCrudResponder;
use Illuminate\Http\Request;

final class GetUserAction extends BaseController
{
    public function __construct(
        private readonly GetUsersUseCase $useCase,
        private readonly UserCrudResponder $responder,
    ) {}

    public function __invoke(Request $request)
    {
        return $this->responder->users(($this->useCase)($request));
    }
}
