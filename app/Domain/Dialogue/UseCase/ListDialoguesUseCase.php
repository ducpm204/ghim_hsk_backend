<?php

declare(strict_types=1);

namespace App\Domain\Dialogue\UseCase;

use App\Domain\Dialogue\Domain\Entity\DialogueLessonsEntity;
use App\Domain\Dialogue\Domain\Repository\DialogueRepository;
use App\Enums\StatusCode;
use App\Http\Requests\API\Dialogue\ListDialoguesRequest;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class ListDialoguesUseCase
{
    private DialogueRepository $dialogueRepository;

    public function __construct(DialogueRepository $dialogueRepository)
    {
        $this->dialogueRepository = $dialogueRepository;
    }

    public function __invoke(ListDialoguesRequest $request): DialogueLessonsEntity
    {
        $dialogues = $this->dialogueRepository->listDialogues($request->validated());

        return $this->makeEntity($dialogues, StatusCode::OK);
    }

    private function makeEntity(LengthAwarePaginator $dialogues, int $statusCode): DialogueLessonsEntity
    {
        return new DialogueLessonsEntity(
            dialogues: $dialogues,
            statusCode: $statusCode
        );
    }
}
