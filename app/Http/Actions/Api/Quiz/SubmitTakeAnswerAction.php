<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\Quiz;

use App\Domain\Quiz\UseCase\SubmitTakeAnswerUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Requests\API\Quiz\SubmitTakeAnswerRequest;
use App\Http\Resources\Api\Quiz\TakeAnswerResource;

final class SubmitTakeAnswerAction extends BaseController
{
    public function __construct(private readonly SubmitTakeAnswerUseCase $useCase) {}

    /**
     * @OA\Post(
     *     path="/takes/{takeId}/answers",
     *     tags={"Takes"},
     *     summary="Save or replace a selected answer",
     *     operationId="submitTakeAnswer",
     *
     *     @OA\Parameter(ref="#/components/parameters/TakeId"),
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *             required={"question_id", "answer_id"},
     *             type="object",
     *
     *             @OA\Property(property="question_id", type="integer", example=1),
     *             @OA\Property(property="answer_id", type="integer", example=2)
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Saved answer or an API error. An unavailable attempt, question, or answer can return status_code 404.",
     *
     *         @OA\JsonContent(
     *             oneOf={
     *
     *                 @OA\Schema(
     *                     required={"data"},
     *                     type="object",
     *
     *                     @OA\Property(property="data", ref="#/components/schemas/TakeAnswer")
     *                 ),
     *
     *                 @OA\Schema(ref="#/components/schemas/ApiError")
     *             }
     *         )
     *     ),
     *
     *     @OA\Response(response=401, ref="#/components/responses/Unauthorized"),
     *     @OA\Response(response=422, ref="#/components/responses/ValidationError")
     * )
     */
    public function __invoke(SubmitTakeAnswerRequest $request, int $takeId): TakeAnswerResource
    {
        return new TakeAnswerResource(($this->useCase)($takeId, $request->integer('question_id'), $request->integer('answer_id')));
    }
}
