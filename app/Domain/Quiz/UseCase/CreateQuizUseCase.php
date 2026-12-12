<?php

declare(strict_types=1);

namespace App\Domain\Quiz\UseCase;

use App\Domain\Quiz\Domain\Entity\QuizEntity;
use App\Domain\Quiz\Domain\Repository\QuizRepository;
use App\Enums\StatusCode;
use App\Http\Requests\API\Quiz\CreateQuizRequest;
use App\Models\Quiz;

final class CreateQuizUseCase
{
    private QuizRepository $quizRepository;

    public function __construct(QuizRepository $quizRepository)
    {
        $this->quizRepository = $quizRepository;
    }

    public function __invoke(CreateQuizRequest $request): QuizEntity
    {
        $quiz = $this->quizRepository->createQuiz($request->validated());

        return $this->makeEntity($quiz, StatusCode::CREATED);
    }

    private function makeEntity(Quiz $quiz, int $statusCode): QuizEntity
    {
        return new QuizEntity(
            quiz: $quiz,
            statusCode: $statusCode
        );
    }
}
