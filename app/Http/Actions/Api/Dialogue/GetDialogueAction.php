<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\Dialogue;

use App\Domain\Dialogue\UseCase\GetDialogueUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Resources\Api\Dialogue\GetDialogueActionResource;
use App\Http\Responders\Api\Dialogue\GetDialogueActionResponder;

class GetDialogueAction extends BaseController
{
    private GetDialogueUseCase $getDialogueUseCase;

    private GetDialogueActionResponder $responder;

    public function __construct(
        GetDialogueUseCase $getDialogueUseCase,
        GetDialogueActionResponder $responder
    ) {
        $this->getDialogueUseCase = $getDialogueUseCase;
        $this->responder = $responder;
    }

    /**
     * @OA\Get(
     *     path="/dialogues/{slug}", tags={"Dialogues"}, operationId="getDialogue",
     *     summary="Read an ordered conversation with speakers, pinyin and sentence audio URLs",
     *
     *     @OA\Parameter(name="slug", in="path", required=true, @OA\Schema(type="string", pattern="^[a-z0-9-]+$")),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Lesson details",
     *
     *         @OA\JsonContent(
     *             type="object", required={"dialogue", "status_code"},
     *
     *             @OA\Property(property="status_code", type="integer"),
     *             @OA\Property(property="dialogue", ref="#/components/schemas/DialogueDetail")
     *         )
     *     ),
     *
     *     @OA\Response(response=401, ref="#/components/responses/Unauthorized"),
     *     @OA\Response(response=404, ref="#/components/responses/ApiError")
     * )
     */
    public function __invoke(string $slug): GetDialogueActionResource
    {
        $dialogueLessonEntity = $this->getDialogueUseCase->__invoke($slug);

        return $this->responder->__invoke(dialogueLessonEntity: $dialogueLessonEntity);
    }
}
