<?php

declare(strict_types=1);

namespace App\Domain\Quiz\UseCase;

use App\Domain\Quiz\Domain\Entity\TakesEntity;
use App\Domain\Quiz\Domain\Repository\QuizRepository;
use App\Enums\StatusCode;
use App\Http\Requests\API\Quiz\ListTakesRequest;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class ListTakesUseCase
{
    private QuizRepository $quizRepository;

    public function __construct(QuizRepository $quizRepository)
    {
        $this->quizRepository = $quizRepository;
    }

    public function __invoke(ListTakesRequest $request): TakesEntity
    {
        $takes = $this->quizRepository->listTakes($request->integer('page', 1));

        return $this->makeEntity($takes, StatusCode::OK);
    }

    private function makeEntity(LengthAwarePaginator $takes, int $statusCode): TakesEntity
    {
        return new TakesEntity(
            takes: $takes,
            statusCode: $statusCode
        );
    }
}
