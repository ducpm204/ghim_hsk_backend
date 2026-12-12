<?php

declare(strict_types=1);

namespace App\Domain\Quiz\Domain\Entity;

use App\Models\TakeAnswer;

class TakeAnswerEntity
{
    private TakeAnswer $takeAnswer;

    private int $statusCode;

    public function __construct(TakeAnswer $takeAnswer, int $statusCode)
    {
        $this->setTakeAnswer($takeAnswer);
        $this->setStatus($statusCode);
    }

    public function getTakeAnswer(): TakeAnswer
    {
        return $this->takeAnswer;
    }

    public function setTakeAnswer(TakeAnswer $takeAnswer): void
    {
        $this->takeAnswer = $takeAnswer;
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
