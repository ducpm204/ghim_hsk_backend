<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\Quiz;

use App\Domain\Quiz\UseCase\ListTopicsUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Responders\Api\Quiz\ListTopicsResponder;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

final class ListTopicsAction extends BaseController
{
    public function __construct(
        private readonly ListTopicsUseCase $useCase,
        private readonly ListTopicsResponder $responder,
    ) {}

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
     *                     required={"data"},
     *                     type="object",
     *
     *                     @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Topic"))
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
    public function __invoke(): AnonymousResourceCollection
    {
        return ($this->responder)(($this->useCase)());
    }
}
