<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\Quiz;

use App\Domain\Quiz\UseCase\ListTakesUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Requests\API\Quiz\ListTakesRequest;
use App\Http\Resources\Api\Quiz\TakeCollection;

final class ListTakesAction extends BaseController
{
    public function __construct(private readonly ListTakesUseCase $useCase) {}

    /**
     * @OA\Get(
     *     path="/takes",
     *     tags={"Takes"},
     *     summary="List your attempts",
     *     operationId="listTakes",
     *
     *     @OA\Parameter(ref="#/components/parameters/Page"),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Attempt page or an API error. List items omit questions.",
     *
     *         @OA\JsonContent(
     *             oneOf={
     *
     *                 @OA\Schema(
     *                     required={"data", "meta"},
     *                     type="object",
     *
     *                     @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/TakeDetail")),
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
    public function __invoke(ListTakesRequest $request): TakeCollection
    {
        return new TakeCollection(($this->useCase)($request->integer('page', 1)));
    }
}
