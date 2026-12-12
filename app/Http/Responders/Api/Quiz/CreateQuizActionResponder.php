<?php

declare(strict_types=1);

namespace App\Http\Responders\Api\Quiz;

use App\Domain\Quiz\Domain\Entity\QuizEntity;
use App\Http\Resources\Api\Quiz\CreateQuizActionResource;

final class CreateQuizActionResponder
{
    public function __invoke(QuizEntity $quizEntity): CreateQuizActionResource
    {
        $resourceAry = $this->makeResource($quizEntity);

        return new CreateQuizActionResource($resourceAry);
    }

    private function makeResource(QuizEntity $quizEntity): array
    {
        return [
            'quiz' => $quizEntity->getQuiz(),
            'status_code' => $quizEntity->getStatus(),
        ];
    }
}
