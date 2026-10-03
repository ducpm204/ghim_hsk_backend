<?php

declare(strict_types=1);

namespace App\Domain\Quiz\UseCase;

use App\Domain\Quiz\Repository\QuizRepository;
use App\Models\Take;

final class FinishTakeUseCase
{
    public function __construct(private readonly QuizRepository $repository) {}

    public function __invoke(int $takeId): Take
    {
        return $this->repository->finishTake($takeId);
    }
}
