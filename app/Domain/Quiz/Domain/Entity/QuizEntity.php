<?php

declare(strict_types=1);

namespace App\Domain\Quiz\Domain\Entity;

use App\Models\Quiz;

class QuizEntity
{
    private Quiz $quiz;

    private int $statusCode;

    public function __construct(Quiz $quiz, int $statusCode)
    {
        $this->setQuiz($quiz);
        $this->setStatus($statusCode);
    }

    public function getQuiz(): Quiz
    {
        return $this->quiz;
    }

    public function setQuiz(Quiz $quiz): void
    {
        $this->quiz = $quiz;
    }

    public function getStatus(): int
    {
        return $this->statusCode;
    }

    public function setStatus(int $statusCode): void
    {
        $this->statusCode = $statusCode;
    }
}
