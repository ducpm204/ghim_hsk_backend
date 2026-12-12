<?php

declare(strict_types=1);

namespace App\Domain\Dialogue\Domain\Entity;

use App\Models\DialogueLesson;

class DialogueLessonEntity
{
    private ?DialogueLesson $dialogue;

    private int $statusCode;

    public function __construct(?DialogueLesson $dialogue, int $statusCode)
    {
        $this->setDialogue($dialogue);
        $this->setStatus($statusCode);
    }

    public function getDialogue(): ?DialogueLesson
    {
        return $this->dialogue;
    }

    public function setDialogue(?DialogueLesson $dialogue): void
    {
        $this->dialogue = $dialogue;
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
