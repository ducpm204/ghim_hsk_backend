<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\Quiz;

use App\Domain\Quiz\UseCase\FinishTakeUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Resources\Api\Quiz\FinishTakeActionResource;
use App\Http\Responders\Api\Quiz\FinishTakeActionResponder;

class FinishTakeAction extends BaseController
{
    private FinishTakeUseCase $finishTakeUseCase;

    private FinishTakeActionResponder $responder;

    public function __construct(
        FinishTakeUseCase $finishTakeUseCase,
        FinishTakeActionResponder $responder
    ) {
        $this->finishTakeUseCase = $finishTakeUseCase;
        $this->responder = $responder;
    }

    /**
     * @OA\Put(
     *     path="/takes/{takeId}/finish",
     *     tags={"Takes"},
     *     summary="Finish and score an attempt",
     *     description="Repeating this request returns the finished attempt.",
     *     operationId="finishTake",
     *
     *     @OA\Parameter(ref="#/components/parameters/TakeId"),
     *
     *     @OA\Response(response=200, ref="#/components/responses/TakeResult"),
     *     @OA\Response(response=401, ref="#/components/responses/Unauthorized")
     * )
     */
    public function __invoke(int $takeId): FinishTakeActionResource
    {
        $takeEntity = $this->finishTakeUseCase->__invoke($takeId);

        return $this->responder->__invoke(takeEntity: $takeEntity);
    }
}
