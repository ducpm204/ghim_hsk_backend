<?php

declare(strict_types=1);

namespace App\Http\Responders\Api\Quiz;

use App\Domain\Quiz\Domain\Entity\TakesEntity;
use App\Http\Resources\Api\Quiz\ListTakesActionResource;

final class ListTakesActionResponder
{
    public function __invoke(TakesEntity $takesEntity): ListTakesActionResource
    {
        $resourceAry = $this->makeResource($takesEntity);

        return new ListTakesActionResource($resourceAry);
    }

    private function makeResource(TakesEntity $takesEntity): array
    {
        return [
            'takes' => $takesEntity->getTakes(),
            'status_code' => $takesEntity->getStatus(),
        ];
    }
}
