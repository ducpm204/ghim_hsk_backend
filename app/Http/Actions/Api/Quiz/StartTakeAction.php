<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\Quiz;

use App\Domain\Quiz\UseCase\StartTakeUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Requests\API\Quiz\StartTakeRequest;
use App\Http\Resources\Api\Quiz\StartTakeActionResource;
use App\Http\Responders\Api\Quiz\StartTakeActionResponder;

class StartTakeAction extends BaseController
{
    private StartTakeUseCase $startTakeUseCase;

    private StartTakeActionResponder $responder;

    public function __construct(
        StartTakeUseCase $startTakeUseCase,
        StartTakeActionResponder $responder
    ) {
        $this->startTakeUseCase = $startTakeUseCase;
        $this->responder = $responder;
    }

    /**
     * @OA\Post(
     *     path="/quizzes/{quizId}/takes",
     *     tags={"Takes"},
     *     summary="Start a quiz attempt",
     *     operationId="startTake",
     *
     *     @OA\Parameter(ref="#/components/parameters/QuizId"),
     *
     *     @OA\Response(
     *         response=200,
     *         description="API error. An unavailable quiz returns status_code 404.",
     *
     *         @OA\JsonContent(ref="#/components/schemas/ApiError")
     *     ),
     *
     *     @OA\Response(
     *         response=201,
     *         description="Attempt started",
     *
     *         @OA\JsonContent(
     *             required={"take", "status_code"},
     *             type="object",
     *
     *             @OA\Property(property="status_code", type="integer"),
     *             @OA\Property(property="take", ref="#/components/schemas/Take")
     *         )
     *     ),
     *
     *     @OA\Response(response=401, ref="#/components/responses/Unauthorized")
     * )
     */
    public function __invoke(StartTakeRequest $request, int $quizId): StartTakeActionResource
    {
        $takeEntity = $this->startTakeUseCase->__invoke($quizId);

        return $this->responder->__invoke(takeEntity: $takeEntity);
    }
}
