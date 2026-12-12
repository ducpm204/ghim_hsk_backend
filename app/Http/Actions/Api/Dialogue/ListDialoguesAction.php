<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\Dialogue;

use App\Domain\Dialogue\UseCase\ListDialoguesUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Requests\API\Dialogue\ListDialoguesRequest;
use App\Http\Resources\Api\Dialogue\ListDialoguesActionResource;
use App\Http\Responders\Api\Dialogue\ListDialoguesActionResponder;

class ListDialoguesAction extends BaseController
{
    private ListDialoguesUseCase $listDialoguesUseCase;

    private ListDialoguesActionResponder $responder;

    public function __construct(
        ListDialoguesUseCase $listDialoguesUseCase,
        ListDialoguesActionResponder $responder
    ) {
        $this->listDialoguesUseCase = $listDialoguesUseCase;
        $this->responder = $responder;
    }

    /**
     * @OA\Get(
     *     path="/dialogues", tags={"Dialogues"}, operationId="listDialogues",
     *     summary="List published conversations (draft preview in local environment)",
     *
     *     @OA\Parameter(name="hsk_level", in="query", @OA\Schema(type="integer", minimum=1, maximum=6)),
     *     @OA\Parameter(name="topic_id", in="query", @OA\Schema(type="integer", minimum=1)),
     *     @OA\Parameter(ref="#/components/parameters/Page"),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Paginated lesson summaries",
     *
     *         @OA\JsonContent(
     *             type="object", required={"dialogues", "meta", "status_code"},
     *
     *             @OA\Property(property="status_code", type="integer"),
     *             @OA\Property(property="meta", ref="#/components/schemas/Pagination"),
     *             @OA\Property(property="dialogues", type="array", @OA\Items(ref="#/components/schemas/Dialogue"))
     *         )
     *     ),
     *
     *     @OA\Response(response=401, ref="#/components/responses/Unauthorized"),
     *     @OA\Response(response=422, ref="#/components/responses/ValidationError")
     * )
     */
    public function __invoke(ListDialoguesRequest $request): ListDialoguesActionResource
    {
        $dialogueLessonsEntity = $this->listDialoguesUseCase->__invoke($request);

        return $this->responder->__invoke(dialogueLessonsEntity: $dialogueLessonsEntity);
    }
}
