<?php

declare(strict_types=1);

namespace App\Domain\Quiz\UseCase;

use App\Domain\Quiz\Domain\Entity\TakeEntity;
use App\Domain\Quiz\Domain\Repository\QuizRepository;
use App\Enums\StatusCode;
use App\Models\Take;

final class FinishTakeUseCase
{
    private QuizRepository $quizRepository;

    public function __construct(QuizRepository $quizRepository)
    {
        $this->quizRepository = $quizRepository;
    }

    public function __invoke(int $takeId): TakeEntity
    {
        $take = $this->quizRepository->finishTake($takeId);

        return $this->makeEntity($take, StatusCode::OK);
    }

    private function makeEntity(Take $take, int $statusCode): TakeEntity
    {
        return new TakeEntity(
            take: $take,
            statusCode: $statusCode
        );
    }
}
