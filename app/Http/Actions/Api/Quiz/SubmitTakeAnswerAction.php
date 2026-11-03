<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\Quiz;

use App\Domain\Quiz\UseCase\SubmitTakeAnswerUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Requests\API\Quiz\SubmitTakeAnswerRequest;
use App\Http\Resources\Api\Quiz\TakeAnswerResource;

final class SubmitTakeAnswerAction extends BaseController
{
    public function __construct(private readonly SubmitTakeAnswerUseCase $useCase) {}

    public function __invoke(SubmitTakeAnswerRequest $request, int $takeId): TakeAnswerResource
    {
        return new TakeAnswerResource(($this->useCase)($takeId, $request->integer('question_id'), $request->integer('answer_id')));
    }
}
