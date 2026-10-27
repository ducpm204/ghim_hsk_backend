<?php

namespace App\Repositories\Quiz;

use App\Models\Quiz;
use Illuminate\Pagination\LengthAwarePaginator;

interface QuizInterface
{
    public function get(array $filters): LengthAwarePaginator;

    public function create(array $data): Quiz;

    public function update(Quiz $quiz, array $data): void;

    public function archive(Quiz $quiz): void;

    public function restore(Quiz $quiz): void;

    public function delete(Quiz $quiz): bool;
}
