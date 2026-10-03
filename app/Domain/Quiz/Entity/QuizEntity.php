<?php

declare(strict_types=1);

namespace App\Domain\Quiz\Entity;

use App\Models\Take;

final class QuizEntity
{
    public function __construct(private readonly Take $take) {}

    public function getTake(): Take
    {
        return $this->take;
    }
}
