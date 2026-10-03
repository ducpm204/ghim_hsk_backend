<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\User;

use App\Domain\User\UseCase\LogoutUseCase;
use App\Http\Controllers\BaseController;
use Illuminate\Http\JsonResponse;

final class LogoutAction extends BaseController
{
    public function __construct(private readonly LogoutUseCase $useCase) {}

    public function __invoke(): JsonResponse
    {
        ($this->useCase)();

        return response()->json(['message' => 'Successfully logged out']);
    }
}
