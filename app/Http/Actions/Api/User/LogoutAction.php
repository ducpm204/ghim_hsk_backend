<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\User;

use App\Domain\User\UseCase\LogoutUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Resources\Api\User\LogoutActionResource;
use App\Http\Responders\Api\User\LogoutActionResponder;

class LogoutAction extends BaseController
{
    private LogoutUseCase $logoutUseCase;

    private LogoutActionResponder $responder;

    public function __construct(
        LogoutUseCase $logoutUseCase,
        LogoutActionResponder $responder
    ) {
        $this->logoutUseCase = $logoutUseCase;
        $this->responder = $responder;
    }

    /**
     * @OA\Post(
     *     path="/auth/logout",
     *     tags={"Auth"},
     *     summary="Invalidate the current JWT",
     *     operationId="logout",
     *
     *     @OA\Response(
     *         response=200,
     *         description="Logout message. API errors also include status_code.",
     *
     *         @OA\JsonContent(
     *             required={"message"},
     *             type="object",
     *
     *             @OA\Property(property="message", type="string", example="Successfully logged out"),
     *             @OA\Property(property="status_code", type="integer")
     *         )
     *     ),
     *
     *     @OA\Response(response=401, ref="#/components/responses/Unauthorized")
     * )
     */
    public function __invoke(): LogoutActionResource
    {
        $authEntity = $this->logoutUseCase->__invoke();

        return $this->responder->__invoke(authEntity: $authEntity);
    }
}
