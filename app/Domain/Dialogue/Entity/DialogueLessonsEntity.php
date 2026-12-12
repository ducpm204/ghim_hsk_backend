<?php

declare(strict_types=1);

namespace App\Domain\Dialogue\Entity;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class DialogueLessonsEntity
{
    public function __construct(private readonly LengthAwarePaginator $lessons) {}

    public function getLessons(): LengthAwarePaginator
    {
        return $this->lessons;
    }
}
