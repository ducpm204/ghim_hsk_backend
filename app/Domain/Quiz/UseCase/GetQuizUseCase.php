<?php

declare(strict_types=1);

namespace App\Domain\Quiz\UseCase;

use App\Domain\Quiz\Repository\QuizRepository;
use App\Models\Quiz;

final class GetQuizUseCase
{
    public function __construct(private readonly QuizRepository $repository) {}

    public function __invoke(int $quizId): Quiz
    {
        return $this->repository->getQuiz($quizId);
    }
}
