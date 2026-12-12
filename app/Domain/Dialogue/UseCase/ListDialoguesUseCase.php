<?php

declare(strict_types=1);

namespace App\Domain\Dialogue\UseCase;

use App\Domain\Dialogue\Entity\DialogueLessonsEntity;
use App\Domain\Dialogue\Repository\DialogueRepository;

final class ListDialoguesUseCase
{
    public function __construct(private readonly DialogueRepository $repository) {}

    /** @param array{hsk_level?: int, topic_id?: int, page?: int} $filters */
    public function __invoke(array $filters): DialogueLessonsEntity
    {
        return new DialogueLessonsEntity($this->repository->listDialogues($filters));
    }
}
