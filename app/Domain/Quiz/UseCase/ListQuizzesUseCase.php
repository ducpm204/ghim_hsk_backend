<?php

declare(strict_types=1);

namespace App\Domain\Quiz\UseCase;

use App\Domain\Quiz\Domain\Entity\QuizzesEntity;
use App\Domain\Quiz\Domain\Repository\QuizRepository;
use App\Enums\StatusCode;
use App\Http\Requests\API\Quiz\ListQuizzesRequest;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class ListQuizzesUseCase
{
    private QuizRepository $quizRepository;

    public function __construct(QuizRepository $quizRepository)
    {
        $this->quizRepository = $quizRepository;
    }

    public function __invoke(ListQuizzesRequest $request): QuizzesEntity
    {
        $quizzes = $this->quizRepository->listQuizzes($request->validated());

        return $this->makeEntity($quizzes, StatusCode::OK);
    }

    private function makeEntity(LengthAwarePaginator $quizzes, int $statusCode): QuizzesEntity
    {
        return new QuizzesEntity(
            quizzes: $quizzes,
            statusCode: $statusCode
        );
    }
}
