<?php

declare(strict_types=1);

namespace App\Domain\Dialogue\UseCase;

use App\Domain\Dialogue\Entity\DialogueLessonEntity;
use App\Domain\Dialogue\Repository\DialogueRepository;
use App\Enums\StatusCode;

final class GetDialogueUseCase
{
    public function __construct(private readonly DialogueRepository $repository) {}

    public function __invoke(string $slug): DialogueLessonEntity
    {
        $lesson = $this->repository->findBySlug($slug);

        return new DialogueLessonEntity($lesson, $lesson ? StatusCode::OK : StatusCode::NOT_FOUND);
    }
}
