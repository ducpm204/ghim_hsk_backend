<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\Quiz;

use App\Domain\Quiz\UseCase\ListTopicsUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Responders\Api\Quiz\ListTopicsResponder;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

final class ListTopicsAction extends BaseController
{
    public function __construct(
        private readonly ListTopicsUseCase $useCase,
        private readonly ListTopicsResponder $responder,
    ) {}

    public function __invoke(): AnonymousResourceCollection
    {
        return ($this->responder)(($this->useCase)());
    }
}
