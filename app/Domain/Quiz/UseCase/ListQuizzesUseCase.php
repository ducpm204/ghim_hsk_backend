<?php

declare(strict_types=1);

namespace App\Domain\Quiz\UseCase;

use App\Domain\Quiz\Repository\QuizRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class ListQuizzesUseCase
{
    public function __construct(private readonly QuizRepository $repository) {}

    public function __invoke(array $filters): LengthAwarePaginator
    {
        return $this->repository->listQuizzes($filters);
    }
}
