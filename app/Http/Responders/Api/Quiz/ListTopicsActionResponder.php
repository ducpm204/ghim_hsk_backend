<?php

declare(strict_types=1);

namespace App\Http\Responders\Api\Quiz;

use App\Domain\Quiz\Domain\Entity\TopicsEntity;
use App\Http\Resources\Api\Quiz\ListTopicsActionResource;

final class ListTopicsActionResponder
{
    public function __invoke(TopicsEntity $topicsEntity): ListTopicsActionResource
    {
        $resourceAry = $this->makeResource($topicsEntity);

        return new ListTopicsActionResource($resourceAry);
    }

    private function makeResource(TopicsEntity $topicsEntity): array
    {
        return [
            'topics' => $topicsEntity->getTopics(),
            'status_code' => $topicsEntity->getStatus(),
        ];
    }
}
