<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\Quiz;

use App\Domain\Quiz\UseCase\StartTakeUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Requests\API\Quiz\StartTakeRequest;
use App\Http\Resources\Api\Quiz\TakeResource;

final class StartTakeAction extends BaseController
{
    public function __construct(private readonly StartTakeUseCase $useCase) {}

    public function __invoke(StartTakeRequest $request, int $quizId): TakeResource
    {
        return new TakeResource(($this->useCase)($quizId));
    }
}
