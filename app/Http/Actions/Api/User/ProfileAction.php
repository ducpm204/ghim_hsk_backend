<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\User;

use App\Domain\User\UseCase\GetUserUseCase;
use App\Http\Controllers\BaseController;
use App\Http\Resources\Api\User\ProfileActionResource;
use App\Http\Responders\Api\User\ProfileActionResponder;

class ProfileAction extends BaseController
{
    private GetUserUseCase $getUserUseCase;

    private ProfileActionResponder $responder;

    public function __construct(
        GetUserUseCase $getUserUseCase,
        ProfileActionResponder $responder
    ) {
        $this->getUserUseCase = $getUserUseCase;
        $this->responder = $responder;
    }

    /**
     * @OA\Get(
     *     path="/auth/profile",
     *     tags={"Auth"},
     *     summary="Get the current user",
     *     operationId="getProfile",
     *
     *     @OA\Response(
     *         response=200,
     *         description="Current user or an API error.",
     *
     *         @OA\JsonContent(
     *             oneOf={
     *
     *                 @OA\Schema(ref="#/components/schemas/UserResponse"),
     *                 @OA\Schema(ref="#/components/schemas/ApiError")
     *             }
     *         )
     *     ),
     *
     *     @OA\Response(response=401, ref="#/components/responses/Unauthorized")
     * )
     */
    public function __invoke(): ProfileActionResource
    {
        $userEntity = $this->getUserUseCase->__invoke();

        return $this->responder->__invoke(userEntity: $userEntity);
    }
}
