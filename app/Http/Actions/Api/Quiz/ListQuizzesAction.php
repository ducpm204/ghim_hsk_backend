<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\Quiz;

use App\Domain\Quiz\UseCase\ListQuizzesUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Requests\API\Quiz\ListQuizzesRequest;
use App\Http\Resources\Api\Quiz\QuizCollection;

final class ListQuizzesAction extends BaseController
{
    public function __construct(private readonly ListQuizzesUseCase $useCase) {}

    public function __invoke(ListQuizzesRequest $request): QuizCollection
    {
        return new QuizCollection(($this->useCase)($request->validated()));
    }
}
