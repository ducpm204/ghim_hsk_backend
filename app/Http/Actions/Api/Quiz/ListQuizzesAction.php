<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\Quiz;

use App\Domain\Quiz\UseCase\ListQuizzesUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Requests\API\Quiz\ListQuizzesRequest;
use App\Http\Resources\Api\Quiz\ListQuizzesActionResource;
use App\Http\Responders\Api\Quiz\ListQuizzesActionResponder;

class ListQuizzesAction extends BaseController
{
    private ListQuizzesUseCase $listQuizzesUseCase;

    private ListQuizzesActionResponder $responder;

    public function __construct(
        ListQuizzesUseCase $listQuizzesUseCase,
        ListQuizzesActionResponder $responder
    ) {
        $this->listQuizzesUseCase = $listQuizzesUseCase;
        $this->responder = $responder;
    }

    /**
     * @OA\Get(
     *     path="/quizzes",
     *     tags={"Quizzes"},
     *     summary="List available quizzes",
     *     operationId="listQuizzes",
     *
     *     @OA\Parameter(
     *         name="q",
     *         in="query",
     *         description="Search quiz titles.",
     *
     *         @OA\Schema(type="string", maxLength=100)
     *     ),
     *
     *     @OA\Parameter(name="topic_id", in="query", @OA\Schema(type="integer")),
     *     @OA\Parameter(name="level", in="query", @OA\Schema(ref="#/components/schemas/HskLevel")),
     *     @OA\Parameter(name="hsk_version", in="query", @OA\Schema(type="string", default="2.0", enum={"2.0", "2026"})),
     *     @OA\Parameter(
     *         name="mine",
     *         in="query",
     *         description="Pass 1 to restrict results to your own quizzes.",
     *
     *         @OA\Schema(type="integer", enum={0, 1})
     *     ),
     *
     *     @OA\Parameter(
     *         name="common",
     *         in="query",
     *         description="Pass 1 to restrict results to quizzes without a host.",
     *
     *         @OA\Schema(type="integer", enum={0, 1})
     *     ),
     *
     *     @OA\Parameter(ref="#/components/parameters/Page"),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Quiz page or an API error. List items omit questions.",
     *
     *         @OA\JsonContent(
     *             oneOf={
     *
     *                 @OA\Schema(
     *                     required={"quizzes", "status_code", "meta"},
     *                     type="object",
     *
     *                     @OA\Property(property="status_code", type="integer"),
     *                     @OA\Property(property="quizzes", type="array", @OA\Items(ref="#/components/schemas/Quiz")),
     *                     @OA\Property(property="meta", ref="#/components/schemas/Pagination")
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
    public function __invoke(ListQuizzesRequest $request): ListQuizzesActionResource
    {
        $quizzesEntity = $this->listQuizzesUseCase->__invoke($request);

        return $this->responder->__invoke(quizzesEntity: $quizzesEntity);
    }
}
