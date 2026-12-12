<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\Quiz;

use App\Domain\Quiz\UseCase\ListTakesUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Requests\API\Quiz\ListTakesRequest;
use App\Http\Resources\Api\Quiz\ListTakesActionResource;
use App\Http\Responders\Api\Quiz\ListTakesActionResponder;

class ListTakesAction extends BaseController
{
    private ListTakesUseCase $listTakesUseCase;

    private ListTakesActionResponder $responder;

    public function __construct(
        ListTakesUseCase $listTakesUseCase,
        ListTakesActionResponder $responder
    ) {
        $this->listTakesUseCase = $listTakesUseCase;
        $this->responder = $responder;
    }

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
     *                     required={"takes", "status_code", "meta"},
     *                     type="object",
     *
     *                     @OA\Property(property="status_code", type="integer"),
     *                     @OA\Property(property="takes", type="array", @OA\Items(ref="#/components/schemas/TakeDetail")),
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
    public function __invoke(ListTakesRequest $request): ListTakesActionResource
    {
        $takesEntity = $this->listTakesUseCase->__invoke($request);

        return $this->responder->__invoke(takesEntity: $takesEntity);
    }
}
