<?php

declare(strict_types=1);

namespace App\Domain\Quiz\UseCase;

use App\Domain\Quiz\Repository\QuizRepository;
use App\Models\Quiz;

final class CreateQuizUseCase
{
    public function __construct(private readonly QuizRepository $repository) {}

    public function __invoke(array $data): Quiz
    {
        return $this->repository->createQuiz($data);
    }
}
