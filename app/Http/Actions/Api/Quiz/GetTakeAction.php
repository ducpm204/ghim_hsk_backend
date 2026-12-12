<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\Quiz;

use App\Domain\Quiz\UseCase\GetTakeUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Resources\Api\Quiz\GetTakeActionResource;
use App\Http\Responders\Api\Quiz\GetTakeActionResponder;

class GetTakeAction extends BaseController
{
    private GetTakeUseCase $getTakeUseCase;

    private GetTakeActionResponder $responder;

    public function __construct(
        GetTakeUseCase $getTakeUseCase,
        GetTakeActionResponder $responder
    ) {
        $this->getTakeUseCase = $getTakeUseCase;
        $this->responder = $responder;
    }

    /**
     * @OA\Get(
     *     path="/takes/{takeId}",
     *     tags={"Takes"},
     *     summary="Get an attempt with its questions",
     *     operationId="getTake",
     *
     *     @OA\Parameter(ref="#/components/parameters/TakeId"),
     *
     *     @OA\Response(response=200, ref="#/components/responses/TakeResult"),
     *     @OA\Response(response=401, ref="#/components/responses/Unauthorized")
     * )
     */
    public function __invoke(int $takeId): GetTakeActionResource
    {
        $takeEntity = $this->getTakeUseCase->__invoke($takeId);

        return $this->responder->__invoke(takeEntity: $takeEntity);
    }
}
