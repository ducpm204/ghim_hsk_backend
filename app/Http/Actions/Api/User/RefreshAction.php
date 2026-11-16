<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\User;

use App\Domain\User\UseCase\RefreshTokenUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Resources\Api\User\LoginActionResource;
use App\Http\Responders\Api\User\LoginActionResponder;

final class RefreshAction extends BaseController
{
    public function __construct(
        private readonly RefreshTokenUseCase $useCase,
        private readonly LoginActionResponder $responder,
    ) {}

    /**
     * @OA\Post(
     *     path="/refresh",
     *     tags={"Auth"},
     *     summary="Rotate a JWT",
     *     description="Send the current JWT as a Bearer token. Expired tokens can be refreshed within the refresh window.",
     *     operationId="refreshToken",
     *
     *     @OA\Response(response=200, ref="#/components/responses/TokenResult")
     * )
     */
    public function __invoke(): LoginActionResource
    {
        return ($this->responder)(($this->useCase)());
    }
}
