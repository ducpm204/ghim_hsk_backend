<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\Dialogue;

use App\Domain\Dialogue\UseCase\ListDialoguesUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Requests\API\Dialogue\ListDialoguesRequest;
use App\Http\Responders\Api\Dialogue\ListDialoguesResponder;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

final class ListDialoguesAction extends BaseController
{
    public function __construct(
        private readonly ListDialoguesUseCase $useCase,
        private readonly ListDialoguesResponder $responder,
    ) {}

    /**
     * @OA\Get(
     *     path="/dialogues", tags={"Dialogues"}, operationId="listDialogues",
     *     summary="List published conversations (draft preview in local environment)",
     *
     *     @OA\Parameter(name="hsk_level", in="query", @OA\Schema(type="integer", minimum=1, maximum=6)),
     *     @OA\Parameter(name="topic_id", in="query", @OA\Schema(type="integer", minimum=1)),
     *     @OA\Parameter(ref="#/components/parameters/Page"),
     *
     *     @OA\Response(response=200, description="Paginated lesson summaries with line and audio counts"),
     *     @OA\Response(response=401, ref="#/components/responses/Unauthorized"),
     *     @OA\Response(response=422, ref="#/components/responses/ValidationError")
     * )
     */
    public function __invoke(ListDialoguesRequest $request): AnonymousResourceCollection
    {
        return ($this->responder)(($this->useCase)($request->validated()));
    }
}
