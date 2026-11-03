<?php

declare(strict_types=1);

namespace App\Domain\Quiz\UseCase;

use App\Domain\Quiz\Repository\QuizRepository;
use App\Models\TakeAnswer;

final class SubmitTakeAnswerUseCase
{
    public function __construct(private readonly QuizRepository $repository) {}

    public function __invoke(int $takeId, int $questionId, int $answerId): TakeAnswer
    {
        return $this->repository->submitTakeAnswer(
            $takeId,
            $questionId,
            $answerId,
        );
    }
}
