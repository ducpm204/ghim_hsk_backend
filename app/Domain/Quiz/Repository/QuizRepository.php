<?php

declare(strict_types=1);

namespace App\Domain\Quiz\Repository;

use App\Models\Take;
use App\Models\TakeAnswer;

interface QuizRepository
{
    public function startTake(int $quizId): Take;

    public function submitTakeAnswer(int $takeId, int $questionId, int $answerId): TakeAnswer;

    public function finishTake(int $takeId): Take;
}
