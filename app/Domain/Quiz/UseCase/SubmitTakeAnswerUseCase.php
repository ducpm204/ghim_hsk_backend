<?php

declare(strict_types=1);

namespace App\Domain\Quiz\UseCase;

use App\Domain\Quiz\Domain\Entity\TakeAnswerEntity;
use App\Domain\Quiz\Domain\Repository\QuizRepository;
use App\Enums\StatusCode;
use App\Http\Requests\API\Quiz\SubmitTakeAnswerRequest;
use App\Models\TakeAnswer;

final class SubmitTakeAnswerUseCase
{
    private QuizRepository $quizRepository;

    public function __construct(QuizRepository $quizRepository)
    {
        $this->quizRepository = $quizRepository;
    }

    public function __invoke(SubmitTakeAnswerRequest $request, int $takeId): TakeAnswerEntity
    {
        $takeAnswer = $this->quizRepository->submitTakeAnswer(
            $takeId,
            $request->integer('question_id'),
            $request->integer('answer_id')
        );

        return $this->makeEntity($takeAnswer, StatusCode::OK);
    }

    private function makeEntity(TakeAnswer $takeAnswer, int $statusCode): TakeAnswerEntity
    {
        return new TakeAnswerEntity(
            takeAnswer: $takeAnswer,
            statusCode: $statusCode
        );
    }
}
