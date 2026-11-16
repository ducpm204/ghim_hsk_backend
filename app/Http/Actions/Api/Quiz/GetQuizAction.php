<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\Quiz;

use App\Domain\Quiz\UseCase\GetQuizUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Resources\Api\Quiz\QuizResource;

final class GetQuizAction extends BaseController
{
    public function __construct(private readonly GetQuizUseCase $useCase) {}

    /**
     * @OA\Get(
     *     path="/quizzes/{quizId}",
     *     tags={"Quizzes"},
     *     summary="Get a quiz with its questions",
     *     operationId="getQuiz",
     *
     *     @OA\Parameter(ref="#/components/parameters/QuizId"),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Quiz details or an API error, including status_code 404 when the quiz is unavailable.",
     *
     *         @OA\JsonContent(
     *             oneOf={
     *
     *                 @OA\Schema(ref="#/components/schemas/QuizResponse"),
     *                 @OA\Schema(ref="#/components/schemas/ApiError")
     *             }
     *         )
     *     ),
     *
     *     @OA\Response(response=401, ref="#/components/responses/Unauthorized")
     * )
     */
    public function __invoke(int $quizId): QuizResource
    {
        return new QuizResource(($this->useCase)($quizId));
    }
}
