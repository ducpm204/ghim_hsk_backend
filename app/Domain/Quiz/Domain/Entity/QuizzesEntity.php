<?php

declare(strict_types=1);

namespace App\Domain\Quiz\Domain\Entity;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class QuizzesEntity
{
    private LengthAwarePaginator $quizzes;

    private int $statusCode;

    public function __construct(LengthAwarePaginator $quizzes, int $statusCode)
    {
        $this->setQuizzes($quizzes);
        $this->setStatus($statusCode);
    }

    public function getQuizzes(): LengthAwarePaginator
    {
        return $this->quizzes;
    }

    public function setQuizzes(LengthAwarePaginator $quizzes): void
    {
        $this->quizzes = $quizzes;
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
