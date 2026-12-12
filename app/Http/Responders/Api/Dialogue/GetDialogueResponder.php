<?php

declare(strict_types=1);

namespace App\Http\Responders\Api\Dialogue;

use App\Domain\Dialogue\Entity\DialogueLessonEntity;
use App\Enums\StatusCode;
use App\Http\Resources\Api\Dialogue\DialogueLessonResource;
use Illuminate\Http\JsonResponse;

final class GetDialogueResponder
{
    public function __invoke(DialogueLessonEntity $entity): DialogueLessonResource|JsonResponse
    {
        if ($entity->getStatus() !== StatusCode::OK) {
            return response()->json(['message' => 'Dialogue not found.'], $entity->getStatus());
        }

        return new DialogueLessonResource($entity->getLesson());
    }
}
