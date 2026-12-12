<?php

declare(strict_types=1);

namespace App\Http\Responders\Api\Quiz;

use App\Domain\Quiz\Domain\Entity\TakeEntity;
use App\Http\Resources\Api\Quiz\StartTakeActionResource;

final class StartTakeActionResponder
{
    public function __invoke(TakeEntity $takeEntity): StartTakeActionResource
    {
        $resourceAry = $this->makeResource($takeEntity);

        return new StartTakeActionResource($resourceAry);
    }

    private function makeResource(TakeEntity $takeEntity): array
    {
        return [
            'take' => $takeEntity->getTake(),
            'status_code' => $takeEntity->getStatus(),
        ];
    }
}
