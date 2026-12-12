<?php

declare(strict_types=1);

namespace App\Domain\Quiz\Domain\Entity;

use Illuminate\Database\Eloquent\Collection;

class TopicsEntity
{
    private Collection $topics;

    private int $statusCode;

    public function __construct(Collection $topics, int $statusCode)
    {
        $this->setTopics($topics);
        $this->setStatus($statusCode);
    }

    public function getTopics(): Collection
    {
        return $this->topics;
    }

    public function setTopics(Collection $topics): void
    {
        $this->topics = $topics;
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
