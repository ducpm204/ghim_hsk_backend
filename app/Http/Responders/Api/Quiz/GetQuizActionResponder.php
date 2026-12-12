<?php

declare(strict_types=1);

namespace App\Http\Responders\Api\Quiz;

use App\Domain\Quiz\Domain\Entity\QuizEntity;
use App\Http\Resources\Api\Quiz\GetQuizActionResource;

final class GetQuizActionResponder
{
    public function __invoke(QuizEntity $quizEntity): GetQuizActionResource
    {
        $resourceAry = $this->makeResource($quizEntity);

        return new GetQuizActionResource($resourceAry);
    }

    private function makeResource(QuizEntity $quizEntity): array
    {
        return [
            'quiz' => $quizEntity->getQuiz(),
            'status_code' => $quizEntity->getStatus(),
        ];
    }
}
