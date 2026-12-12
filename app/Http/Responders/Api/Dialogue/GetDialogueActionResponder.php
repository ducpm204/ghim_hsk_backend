<?php

declare(strict_types=1);

namespace App\Http\Responders\Api\Dialogue;

use App\Domain\Dialogue\Domain\Entity\DialogueLessonEntity;
use App\Http\Resources\Api\Dialogue\GetDialogueActionResource;

final class GetDialogueActionResponder
{
    public function __invoke(DialogueLessonEntity $dialogueLessonEntity): GetDialogueActionResource
    {
        $resourceAry = $this->makeResource($dialogueLessonEntity);

        return new GetDialogueActionResource($resourceAry);
    }

    private function makeResource(DialogueLessonEntity $dialogueLessonEntity): array
    {
        return [
            'dialogue' => $dialogueLessonEntity->getDialogue(),
            'status_code' => $dialogueLessonEntity->getStatus(),
        ];
    }
}
