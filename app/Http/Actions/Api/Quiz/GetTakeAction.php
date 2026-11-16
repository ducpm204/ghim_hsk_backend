<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\Quiz;

use App\Domain\Quiz\UseCase\GetTakeUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Resources\Api\Quiz\TakeDetailResource;

final class GetTakeAction extends BaseController
{
    public function __construct(private readonly GetTakeUseCase $useCase) {}

    /**
     * @OA\Get(
     *     path="/takes/{takeId}",
     *     tags={"Takes"},
     *     summary="Get an attempt with its questions",
     *     operationId="getTake",
     *
     *     @OA\Parameter(ref="#/components/parameters/TakeId"),
     *
     *     @OA\Response(response=200, ref="#/components/responses/TakeResult"),
     *     @OA\Response(response=401, ref="#/components/responses/Unauthorized")
     * )
     */
    public function __invoke(int $takeId): TakeDetailResource
    {
        return new TakeDetailResource(($this->useCase)($takeId));
    }
}
