<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\User;

use App\Domain\User\UseCase\RefreshTokenUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Resources\Api\User\RefreshActionResource;
use App\Http\Responders\Api\User\RefreshActionResponder;

class RefreshAction extends BaseController
{
    private RefreshTokenUseCase $refreshTokenUseCase;

    private RefreshActionResponder $responder;

    public function __construct(
        RefreshTokenUseCase $refreshTokenUseCase,
        RefreshActionResponder $responder
    ) {
        $this->refreshTokenUseCase = $refreshTokenUseCase;
        $this->responder = $responder;
    }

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
    public function __invoke(): RefreshActionResource
    {
        $authEntity = $this->refreshTokenUseCase->__invoke();

        return $this->responder->__invoke(authEntity: $authEntity);
    }
}
