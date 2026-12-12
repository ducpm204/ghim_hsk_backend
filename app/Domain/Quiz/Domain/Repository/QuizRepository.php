<?php

declare(strict_types=1);

namespace App\Domain\Quiz\Domain\Repository;

use App\Models\Quiz;
use App\Models\Take;
use App\Models\TakeAnswer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface QuizRepository
{
    public function listTopics(): Collection;

    public function listQuizzes(array $filters): LengthAwarePaginator;

    public function getQuiz(int $quizId): Quiz;

    public function createQuiz(array $data): Quiz;

    public function listTakes(int $page): LengthAwarePaginator;

    public function getTake(int $takeId): Take;

    public function startTake(int $quizId): Take;

    public function submitTakeAnswer(int $takeId, int $questionId, int $answerId): TakeAnswer;

    public function finishTake(int $takeId): Take;
}
