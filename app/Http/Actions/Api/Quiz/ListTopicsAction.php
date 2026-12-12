<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\Quiz;

use App\Domain\Quiz\UseCase\ListTopicsUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Resources\Api\Quiz\ListTopicsActionResource;
use App\Http\Responders\Api\Quiz\ListTopicsActionResponder;

class ListTopicsAction extends BaseController
{
    private ListTopicsUseCase $listTopicsUseCase;

    private ListTopicsActionResponder $responder;

    public function __construct(
        ListTopicsUseCase $listTopicsUseCase,
        ListTopicsActionResponder $responder
    ) {
        $this->listTopicsUseCase = $listTopicsUseCase;
        $this->responder = $responder;
    }

    /**
     * @OA\Get(
     *     path="/topics",
     *     tags={"Quizzes"},
     *     summary="List active topics",
     *     operationId="listTopics",
     *
     *     @OA\Response(
     *         response=200,
     *         description="Active topics or an API error.",
     *
     *         @OA\JsonContent(
     *             oneOf={
     *
     *                 @OA\Schema(
     *                     required={"topics", "status_code"},
     *                     type="object",
     *
     *                     @OA\Property(property="status_code", type="integer"),
     *                     @OA\Property(property="topics", type="array", @OA\Items(ref="#/components/schemas/Topic"))
     *                 ),
     *
     *                 @OA\Schema(ref="#/components/schemas/ApiError")
     *             }
     *         )
     *     ),
     *
     *     @OA\Response(response=401, ref="#/components/responses/Unauthorized")
     * )
     */
    public function __invoke(): ListTopicsActionResource
    {
        $topicsEntity = $this->listTopicsUseCase->__invoke();

        return $this->responder->__invoke(topicsEntity: $topicsEntity);
    }
}
