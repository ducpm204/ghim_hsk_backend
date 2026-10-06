<?php

declare(strict_types=1);

namespace App\Domain\Quiz\UseCase;

use App\Domain\Quiz\Repository\QuizRepository;
use App\Http\Requests\API\Quiz\SubmitTakeAnswerRequest;
use App\Models\TakeAnswer;

final class SubmitTakeAnswerUseCase
{
    public function __construct(private readonly QuizRepository $repository) {}

    public function __invoke(int $takeId, SubmitTakeAnswerRequest $request): TakeAnswer
    {
        return $this->repository->submitTakeAnswer(
            $takeId,
            $request->integer('question_id'),
            $request->integer('answer_id'),
        );
    }
}
