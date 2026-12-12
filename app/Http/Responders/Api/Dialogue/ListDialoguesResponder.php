<?php

declare(strict_types=1);

namespace App\Http\Responders\Api\Dialogue;

use App\Domain\Dialogue\Entity\DialogueLessonsEntity;
use App\Http\Resources\Api\Dialogue\DialogueLessonResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

final class ListDialoguesResponder
{
    public function __invoke(DialogueLessonsEntity $entity): AnonymousResourceCollection
    {
        return DialogueLessonResource::collection($entity->getLessons());
    }
}
