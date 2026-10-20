<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\User;

use App\Domain\User\UseCase\GetUserUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Resources\Api\User\UserResource;
use App\Http\Responders\Api\User\UserResponder;
use Illuminate\Http\Request;

final class ProfileAction extends BaseController
{
    public function __construct(
        private readonly GetUserUseCase $useCase,
        private readonly UserResponder $responder,
    ) {}

    public function __invoke(Request $request): UserResource
    {
        return $this->responder->user(($this->useCase)($request->user()->getKey()));
    }
}
