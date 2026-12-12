<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\Dialogue;

use App\Domain\Dialogue\UseCase\GetDialogueUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Resources\Api\Dialogue\DialogueLessonResource;
use App\Http\Responders\Api\Dialogue\GetDialogueResponder;
use Illuminate\Http\JsonResponse;

final class GetDialogueAction extends BaseController
{
    public function __construct(
        private readonly GetDialogueUseCase $useCase,
        private readonly GetDialogueResponder $responder,
    ) {}

    /**
     * @OA\Get(
     *     path="/dialogues/{slug}", tags={"Dialogues"}, operationId="getDialogue",
     *     summary="Read an ordered conversation with speakers, pinyin and sentence audio URLs",
     *
     *     @OA\Parameter(name="slug", in="path", required=true, @OA\Schema(type="string", pattern="^[a-z0-9-]+$")),
     *
     *     @OA\Response(response=200, description="Lesson details in a data envelope"),
     *     @OA\Response(response=401, ref="#/components/responses/Unauthorized"),
     *     @OA\Response(response=404, description="Lesson is unavailable")
     * )
     */
    public function __invoke(string $slug): DialogueLessonResource|JsonResponse
    {
        return ($this->responder)(($this->useCase)($slug));
    }
}
