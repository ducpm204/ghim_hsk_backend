<?php

declare(strict_types=1);

namespace App\Http\Responders\Api\Quiz;

use App\Domain\Quiz\Domain\Entity\QuizzesEntity;
use App\Http\Resources\Api\Quiz\ListQuizzesActionResource;

final class ListQuizzesActionResponder
{
    public function __invoke(QuizzesEntity $quizzesEntity): ListQuizzesActionResource
    {
        $resourceAry = $this->makeResource($quizzesEntity);

        return new ListQuizzesActionResource($resourceAry);
    }

    private function makeResource(QuizzesEntity $quizzesEntity): array
    {
        return [
            'quizzes' => $quizzesEntity->getQuizzes(),
            'status_code' => $quizzesEntity->getStatus(),
        ];
    }
}
