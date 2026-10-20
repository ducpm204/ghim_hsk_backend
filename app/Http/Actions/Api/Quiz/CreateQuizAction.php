<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\Quiz;

use App\Domain\Quiz\UseCase\CreateQuizUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Requests\API\Quiz\CreateQuizRequest;
use App\Http\Resources\Api\Quiz\QuizResource;
use Illuminate\Http\JsonResponse;

final class CreateQuizAction extends BaseController
{
    public function __construct(private readonly CreateQuizUseCase $useCase) {}

    public function __invoke(CreateQuizRequest $request): JsonResponse
    {
        return (new QuizResource(($this->useCase)($request->validated())))->response()->setStatusCode(201);
    }
}
