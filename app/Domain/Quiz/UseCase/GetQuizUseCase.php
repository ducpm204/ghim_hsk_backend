<?php

declare(strict_types=1);

namespace App\Domain\Quiz\UseCase;

use App\Domain\Quiz\Domain\Entity\QuizEntity;
use App\Domain\Quiz\Domain\Repository\QuizRepository;
use App\Enums\StatusCode;
use App\Models\Quiz;

final class GetQuizUseCase
{
    private QuizRepository $quizRepository;

    public function __construct(QuizRepository $quizRepository)
    {
        $this->quizRepository = $quizRepository;
    }

    public function __invoke(int $quizId): QuizEntity
    {
        $quiz = $this->quizRepository->getQuiz($quizId);

        return $this->makeEntity($quiz, StatusCode::OK);
    }

    private function makeEntity(Quiz $quiz, int $statusCode): QuizEntity
    {
        return new QuizEntity(
            quiz: $quiz,
            statusCode: $statusCode
        );
    }
}
