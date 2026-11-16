<?php

declare(strict_types=1);

namespace App\Http\Actions\Api\User;

use App\Domain\User\UseCase\LogoutUseCase;
use App\Http\Controllers\BaseController;
use Illuminate\Http\JsonResponse;

final class LogoutAction extends BaseController
{
    public function __construct(private readonly LogoutUseCase $useCase) {}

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
    public function __invoke(): JsonResponse
    {
        ($this->useCase)();

        return response()->json(['message' => 'Successfully logged out']);
    }
}
