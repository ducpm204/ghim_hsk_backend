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

    public function __invoke(RegisterUserRequest $request): JsonResponse
    {
        return $this->responder->user(($this->useCase)($request))->response()->setStatusCode(201);
    }
}
