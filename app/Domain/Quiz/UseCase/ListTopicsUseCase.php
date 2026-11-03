<?php

declare(strict_types=1);

namespace App\Domain\Quiz\UseCase;

use App\Domain\Quiz\Entity\TopicsEntity;
use App\Domain\Quiz\Repository\QuizRepository;

final class ListTopicsUseCase
{
    public function __construct(private readonly QuizRepository $repository) {}

    public function __invoke(): TopicsEntity
    {
        return new TopicsEntity($this->repository->listTopics());
    }
}
