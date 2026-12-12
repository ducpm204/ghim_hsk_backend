<?php

declare(strict_types=1);

namespace App\Domain\Dialogue\UseCase;

use App\Domain\Dialogue\Domain\Entity\DialogueLessonEntity;
use App\Domain\Dialogue\Domain\Repository\DialogueRepository;
use App\Enums\StatusCode;
use App\Models\DialogueLesson;

final class GetDialogueUseCase
{
    private DialogueRepository $dialogueRepository;

    public function __construct(DialogueRepository $dialogueRepository)
    {
        $this->dialogueRepository = $dialogueRepository;
    }

    public function __invoke(string $slug): DialogueLessonEntity
    {
        $dialogue = $this->dialogueRepository->findBySlug($slug);

        return $this->makeEntity($dialogue, $dialogue ? StatusCode::OK : StatusCode::NOT_FOUND);
    }

    private function makeEntity(?DialogueLesson $dialogue, int $statusCode): DialogueLessonEntity
    {
        return new DialogueLessonEntity(
            dialogue: $dialogue,
            statusCode: $statusCode
        );
    }
}
