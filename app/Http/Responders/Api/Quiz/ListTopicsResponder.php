<?php

declare(strict_types=1);

namespace App\Http\Responders\Api\Quiz;

use App\Domain\Quiz\Entity\TopicsEntity;
use App\Http\Resources\Api\Quiz\TopicResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

final class ListTopicsResponder
{
    public function __invoke(TopicsEntity $entity): AnonymousResourceCollection
    {
        return TopicResource::collection($entity->getTopics());
    }
}
