<?php

declare(strict_types=1);

use App\Http\Actions\Api\Dialogue\GetDialogueAction;
use App\Http\Actions\Api\Dialogue\ListDialoguesAction;
use App\Http\Actions\Api\Quiz\CreateQuizAction;
use App\Http\Actions\Api\Quiz\FinishTakeAction;
use App\Http\Actions\Api\Quiz\GetQuizAction;
use App\Http\Actions\Api\Quiz\GetTakeAction;
use App\Http\Actions\Api\Quiz\ListQuizzesAction;
use App\Http\Actions\Api\Quiz\ListTakesAction;
use App\Http\Actions\Api\Quiz\ListTopicsAction;
use App\Http\Actions\Api\Quiz\StartTakeAction;
use App\Http\Actions\Api\Quiz\SubmitTakeAnswerAction;
use App\Http\Actions\Api\User\LoginAction;
use App\Http\Actions\Api\User\LogoutAction;
use App\Http\Actions\Api\User\ProfileAction;
use App\Http\Actions\Api\User\RefreshAction;
use App\Http\Actions\Api\User\RegisterAction;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function (): void {
    Route::post('/login', LoginAction::class);
    Route::post('/register', RegisterAction::class)->middleware('throttle:5,1');
});

Route::post('/refresh', RefreshAction::class);

Route::group(['middleware' => ['jwt.verify', 'auth.jwt']], function (): void {
    Route::post('auth/logout', LogoutAction::class);
    Route::get('auth/profile', ProfileAction::class);
    Route::get('quizzes', ListQuizzesAction::class);
    Route::get('topics', ListTopicsAction::class);
    Route::get('dialogues', ListDialoguesAction::class);
    Route::get('dialogues/{slug}', GetDialogueAction::class)->where('slug', '[a-z0-9-]+');
    Route::post('quizzes', CreateQuizAction::class);
    Route::get('quizzes/{quizId}', GetQuizAction::class)->whereNumber('quizId');
    Route::get('takes', ListTakesAction::class)->name('quiz.takes.index');
    Route::get('takes/{takeId}', GetTakeAction::class)->whereNumber('takeId');
    Route::post('quizzes/{quizId}/takes', StartTakeAction::class)->whereNumber('quizId');
    Route::post('takes/{takeId}/answers', SubmitTakeAnswerAction::class)->whereNumber('takeId');
    Route::put('takes/{takeId}/finish', FinishTakeAction::class)->whereNumber('takeId');
});
