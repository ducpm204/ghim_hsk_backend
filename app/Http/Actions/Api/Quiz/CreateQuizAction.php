<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\Quiz;

use App\Domain\Quiz\UseCase\CreateQuizUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Requests\API\Quiz\CreateQuizRequest;
use App\Http\Resources\Api\Quiz\QuizResource;
use Illuminate\Http\JsonResponse;

final class CreateQuizAction extends BaseController
{
    public function __construct(private readonly CreateQuizUseCase $useCase) {}

    /**
     * @OA\Post(
     *     path="/quizzes",
     *     tags={"Quizzes"},
     *     summary="Create and publish a quiz",
     *     operationId="createQuiz",
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *             example={
     *                 "title": "HSK 1 greetings",
     *                 "level": "HSK1",
     *                 "questions": {
     *                     {
     *                         "content": "What does 你好 mean?",
     *                         "answers": {{"content": "Hello"}, {"content": "Goodbye"}},
     *                         "correct_answer_index": 0
     *                     }
     *                 }
     *             },
     *             ref="#/components/schemas/CreateQuizRequest"
     *         )
     *     ),
     *
     *     @OA\Response(response=200, ref="#/components/responses/ApiError"),
     *     @OA\Response(
     *         response=201,
     *         description="Quiz created",
     *
     *         @OA\JsonContent(ref="#/components/schemas/QuizResponse")
     *     ),
     *
     *     @OA\Response(response=401, ref="#/components/responses/Unauthorized"),
     *     @OA\Response(response=422, ref="#/components/responses/ValidationError")
     * )
     */
    public function __invoke(CreateQuizRequest $request): JsonResponse
    {
        return (new QuizResource(($this->useCase)($request->validated())))->response()->setStatusCode(201);
    }
}
