<?php

declare(strict_types=1);

namespace App\Http\Responders\Api\Quiz;

use App\Domain\Quiz\Domain\Entity\TakeAnswerEntity;
use App\Http\Resources\Api\Quiz\SubmitTakeAnswerActionResource;

final class SubmitTakeAnswerActionResponder
{
    public function __invoke(TakeAnswerEntity $takeAnswerEntity): SubmitTakeAnswerActionResource
    {
        $resourceAry = $this->makeResource($takeAnswerEntity);

        return new SubmitTakeAnswerActionResource($resourceAry);
    }

    private function makeResource(TakeAnswerEntity $takeAnswerEntity): array
    {
        return [
            'take_answer' => $takeAnswerEntity->getTakeAnswer(),
            'status_code' => $takeAnswerEntity->getStatus(),
        ];
    }
}
