<?php

declare(strict_types=1);

namespace App\Domain\Quiz\Domain\Entity;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TakesEntity
{
    private LengthAwarePaginator $takes;

    private int $statusCode;

    public function __construct(LengthAwarePaginator $takes, int $statusCode)
    {
        $this->setTakes($takes);
        $this->setStatus($statusCode);
    }

    public function getTakes(): LengthAwarePaginator
    {
        return $this->takes;
    }

    public function setTakes(LengthAwarePaginator $takes): void
    {
        $this->takes = $takes;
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
