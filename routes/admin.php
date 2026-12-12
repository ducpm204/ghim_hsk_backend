<?php

use App\Http\Controllers\Admin\AdminActivityController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DialogueMediaController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Controllers\Admin\TakeController;
use App\Http\Controllers\Admin\TopicController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('login', [LoginController::class, 'index'])->name('admin.login.index');
Route::post('login', [LoginController::class, 'store'])->middleware('throttle:admin-login')->name('admin.login.store');

// Password reset (từ routes/web cũ, chuyển sang prefix admin)
Route::get('forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('admin.password.request');
Route::post('forgot-password', [AuthController::class, 'sendResetLinkEmail'])->middleware('throttle:admin-password')->name('admin.password.email');
Route::get('reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('admin.password.reset');
Route::post('reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:admin-password')->name('admin.password.update');

Route::group([
    'as' => 'admin.',
    'middleware' => ['assign.guard:admin', 'admin'],
], function () {

    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::post('users/check-email', [UserController::class, 'checkEmail'])->name('users.check-email');
    Route::resource('users', UserController::class);
    Route::resource('quizzes', QuizController::class);
    Route::get('dialogues/{lesson?}', [DialogueMediaController::class, 'index'])->name('dialogues.index');
    Route::post('dialogues/{lesson}/media', [DialogueMediaController::class, 'store'])->name('dialogues.store');
    Route::resource('topics', TopicController::class);
    Route::patch('quizzes/{quiz}/archive', [QuizController::class, 'archive'])->name('quizzes.archive');
    Route::patch('quizzes/{quiz}/restore', [QuizController::class, 'restore'])->name('quizzes.restore');
    Route::resource('takes', TakeController::class)->only(['index', 'show']);
    Route::get('activities', [AdminActivityController::class, 'index'])->name('activities.index');

    // Profile settings
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('profile', [ProfileController::class, 'update'])->name('profile.update');

});
