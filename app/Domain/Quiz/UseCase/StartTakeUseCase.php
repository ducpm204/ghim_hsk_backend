<?php

declare(strict_types=1);

namespace App\Domain\Quiz\UseCase;

use App\Domain\Quiz\Repository\QuizRepository;
use App\Models\Take;

final class StartTakeUseCase
{
    public function __construct(private readonly QuizRepository $repository) {}

    public function __invoke(int $quizId): Take
    {
        return $this->repository->startTake($quizId);
    }
}
