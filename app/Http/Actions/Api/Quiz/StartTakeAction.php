<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\Quiz;

use App\Domain\Quiz\UseCase\StartTakeUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Requests\API\Quiz\StartTakeRequest;
use App\Http\Resources\Api\Quiz\TakeResource;

final class StartTakeAction extends BaseController
{
    public function __construct(private readonly StartTakeUseCase $useCase) {}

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
     *             required={"data"},
     *             type="object",
     *
     *             @OA\Property(property="data", ref="#/components/schemas/Take")
     *         )
     *     ),
     *
     *     @OA\Response(response=401, ref="#/components/responses/Unauthorized")
     * )
     */
    public function __invoke(StartTakeRequest $request, int $quizId): TakeResource
    {
        return new TakeResource(($this->useCase)($quizId));
    }
}
