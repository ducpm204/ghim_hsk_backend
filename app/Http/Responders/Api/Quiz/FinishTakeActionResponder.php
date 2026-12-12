<?php

declare(strict_types=1);

namespace App\Http\Responders\Api\Quiz;

use App\Domain\Quiz\Domain\Entity\TakeEntity;
use App\Http\Resources\Api\Quiz\FinishTakeActionResource;

final class FinishTakeActionResponder
{
    public function __invoke(TakeEntity $takeEntity): FinishTakeActionResource
    {
        $resourceAry = $this->makeResource($takeEntity);

        return new FinishTakeActionResource($resourceAry);
    }

    private function makeResource(TakeEntity $takeEntity): array
    {
        return [
            'take' => $takeEntity->getTake(),
            'status_code' => $takeEntity->getStatus(),
        ];
    }
}
