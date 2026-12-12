<?php

declare(strict_types=1);

namespace App\Domain\Quiz\Domain\Entity;

use App\Models\Take;

class TakeEntity
{
    private Take $take;

    private int $statusCode;

    public function __construct(Take $take, int $statusCode)
    {
        $this->setTake($take);
        $this->setStatus($statusCode);
    }

    public function getTake(): Take
    {
        return $this->take;
    }

    public function setTake(Take $take): void
    {
        $this->take = $take;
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
