<?php

declare(strict_types=1);

namespace App\Domain\Dialogue\Domain\Entity;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class DialogueLessonsEntity
{
    private LengthAwarePaginator $dialogues;

    private int $statusCode;

    public function __construct(LengthAwarePaginator $dialogues, int $statusCode)
    {
        $this->setDialogues($dialogues);
        $this->setStatus($statusCode);
    }

    public function getDialogues(): LengthAwarePaginator
    {
        return $this->dialogues;
    }

    public function setDialogues(LengthAwarePaginator $dialogues): void
    {
        $this->dialogues = $dialogues;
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
