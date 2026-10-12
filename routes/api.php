<?php

declare(strict_types=1);

use App\Http\Actions\Api\Quiz\FinishTakeAction;
use App\Http\Actions\Api\Quiz\StartTakeAction;
use App\Http\Actions\Api\Quiz\SubmitTakeAnswerAction;
use App\Http\Actions\Api\User\CreateUserAction;
use App\Http\Actions\Api\User\DeleteUserAction;
use App\Http\Actions\Api\User\GetUserAction;
use App\Http\Actions\Api\User\GetUserByIdAction;
use App\Http\Actions\Api\User\LoginAction;
use App\Http\Actions\Api\User\LogoutAction;
use App\Http\Actions\Api\User\UpdateUserAction;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function (): void {
    Route::post('/login', LoginAction::class);
});

Route::group(['middleware' => ['jwt.verify', 'auth.jwt']], function (): void {
    Route::post('auth/logout', LogoutAction::class);
    Route::post('quizzes/{quizId}/takes', StartTakeAction::class);
    Route::post('takes/{takeId}/answers', SubmitTakeAnswerAction::class);
    Route::put('takes/{takeId}/finish', FinishTakeAction::class);

    Route::prefix('users')->group(function (): void {
        Route::get('', GetUserAction::class);
        Route::post('', CreateUserAction::class);
        Route::get('{id}', GetUserByIdAction::class);
        Route::put('{id}', UpdateUserAction::class);
        Route::delete('{id}', DeleteUserAction::class);
    });
});
