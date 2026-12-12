<?php

declare(strict_types=1);

namespace App\Domain\Dialogue\Entity;

use App\Models\DialogueLesson;

final class DialogueLessonEntity
{
    public function __construct(
        private readonly ?DialogueLesson $lesson,
        private readonly int $statusCode,
    ) {}

    public function getLesson(): ?DialogueLesson
    {
        return $this->lesson;
    }

    public function getStatus(): int
    {
        return $this->statusCode;
    }
}
