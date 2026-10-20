<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\Quiz;

use App\Domain\Quiz\UseCase\ListTakesUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Requests\API\Quiz\ListQuizzesRequest;
use App\Http\Resources\Api\Quiz\TakeCollection;

final class ListTakesAction extends BaseController
{
    public function __construct(private readonly ListTakesUseCase $useCase) {}

    public function __invoke(ListQuizzesRequest $request): TakeCollection
    {
        return new TakeCollection(($this->useCase)($request->integer('page', 1)));
    }
}
