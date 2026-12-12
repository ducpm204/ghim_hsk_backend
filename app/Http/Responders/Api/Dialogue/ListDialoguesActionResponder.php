<?php

declare(strict_types=1);

namespace App\Http\Responders\Api\Dialogue;

use App\Domain\Dialogue\Domain\Entity\DialogueLessonsEntity;
use App\Http\Resources\Api\Dialogue\ListDialoguesActionResource;

final class ListDialoguesActionResponder
{
    public function __invoke(DialogueLessonsEntity $dialogueLessonsEntity): ListDialoguesActionResource
    {
        $resourceAry = $this->makeResource($dialogueLessonsEntity);

        return new ListDialoguesActionResource($resourceAry);
    }

    private function makeResource(DialogueLessonsEntity $dialogueLessonsEntity): array
    {
        return [
            'dialogues' => $dialogueLessonsEntity->getDialogues(),
            'status_code' => $dialogueLessonsEntity->getStatus(),
        ];
    }
}
