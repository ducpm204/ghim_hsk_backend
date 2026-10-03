<?php

declare(strict_types=1);

use App\Http\Actions\Api\User\CreateUserAction;
use App\Http\Actions\Api\User\DeleteUserAction;
use App\Http\Actions\Api\User\GetUserAction;
use App\Http\Actions\Api\User\GetUserByIdAction;
use App\Http\Actions\Api\User\LogoutAction;
use App\Http\Actions\Api\User\UpdateUserAction;
use App\Http\Actions\Api\Quiz\FinishTakeAction;
use App\Http\Actions\Api\Quiz\StartTakeAction;
use App\Http\Actions\Api\Quiz\SubmitTakeAnswerAction;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function (): void {
    Route::post('/login', \App\Http\Actions\Api\User\LoginAction::class);
});

Route::group(['middleware' => ['jwt.verify', 'auth.jwt']], function (): void {
    Route::post('auth/logout', LogoutAction::class);
    Route::post('quizzes/{quiz_id}/takes', StartTakeAction::class)->whereNumber('quiz_id');
    Route::post('takes/{take_id}/answers', SubmitTakeAnswerAction::class)->whereNumber('take_id');
    Route::put('takes/{take_id}/finish', FinishTakeAction::class)->whereNumber('take_id');

    Route::prefix('users')->group(function (): void {
        Route::get('', GetUserAction::class);
        Route::post('', CreateUserAction::class);
        Route::get('{id}', GetUserByIdAction::class)->where('id', '[0-9]+');
        Route::put('{id}', UpdateUserAction::class)->where('id', '[0-9]+')->name('api.update_user');
        Route::delete('{id}', DeleteUserAction::class)->where('id', '[0-9]+');
    });
});

Route::prefix('users')->group(function (): void {
    Route::get('', GetUserAction::class);
    Route::post('', CreateUserAction::class);
    Route::get('{id}', GetUserByIdAction::class)->where('id', '[0-9]+');
    Route::put('{id}', UpdateUserAction::class)->where('id', '[0-9]+')->name('api.update_user');
    Route::delete('{id}', DeleteUserAction::class)->where('id', '[0-9]+');
});
