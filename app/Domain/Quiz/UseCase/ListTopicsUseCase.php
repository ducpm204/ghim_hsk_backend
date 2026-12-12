<?php

declare(strict_types=1);

namespace App\Domain\Quiz\UseCase;

use App\Domain\Quiz\Domain\Entity\TopicsEntity;
use App\Domain\Quiz\Domain\Repository\QuizRepository;
use App\Enums\StatusCode;
use Illuminate\Database\Eloquent\Collection;

final class ListTopicsUseCase
{
    private QuizRepository $quizRepository;

    public function __construct(QuizRepository $quizRepository)
    {
        $this->quizRepository = $quizRepository;
    }

    public function __invoke(): TopicsEntity
    {
        $topics = $this->quizRepository->listTopics();

        return $this->makeEntity($topics, StatusCode::OK);
    }

    private function makeEntity(Collection $topics, int $statusCode): TopicsEntity
    {
        return new TopicsEntity(
            topics: $topics,
            statusCode: $statusCode
        );
    }
}
