<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\Quiz;

use App\Domain\Quiz\UseCase\GetQuizUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Resources\Api\Quiz\QuizResource;

final class GetQuizAction extends BaseController
{
    public function __construct(private readonly GetQuizUseCase $useCase) {}

    public function __invoke(int $quizId): QuizResource
    {
        return new QuizResource(($this->useCase)($quizId));
    }
}
