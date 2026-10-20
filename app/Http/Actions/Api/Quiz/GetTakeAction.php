<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\Quiz;

use App\Domain\Quiz\UseCase\GetTakeUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Resources\Api\Quiz\TakeDetailResource;

final class GetTakeAction extends BaseController
{
    public function __construct(private readonly GetTakeUseCase $useCase) {}

    public function __invoke(int $takeId): TakeDetailResource
    {
        return new TakeDetailResource(($this->useCase)($takeId));
    }
}
