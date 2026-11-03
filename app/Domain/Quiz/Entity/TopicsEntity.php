<?php

declare(strict_types=1);

namespace App\Domain\Quiz\Entity;

use Illuminate\Database\Eloquent\Collection;

final class TopicsEntity
{
    public function __construct(private readonly Collection $topics) {}

    public function getTopics(): Collection
    {
        return $this->topics;
    }
}
