<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\Quiz;

use App\Domain\Quiz\UseCase\FinishTakeUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Resources\Api\Quiz\TakeResource;

final class FinishTakeAction extends BaseController
{
    public function __construct(private readonly FinishTakeUseCase $useCase) {}

    public function __invoke(int $takeId): TakeResource
    {
        return new TakeResource(($this->useCase)($takeId));
    }
}
