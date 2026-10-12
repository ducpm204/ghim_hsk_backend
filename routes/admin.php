<?php

use App\Http\Controllers\Admin\ChatbotController;
use App\Http\Controllers\Admin\CompanyChatbotController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\CompanyFileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('login', [LoginController::class, 'index'])->name('admin.login.index');
Route::post('login', [LoginController::class, 'store'])->name('admin.login.store');

// Password reset (từ routes/web cũ, chuyển sang prefix admin)
Route::get('forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('admin.password.request');
Route::post('forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('admin.password.email');
Route::get('reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('admin.password.reset');
Route::post('reset-password', [AuthController::class, 'resetPassword'])->name('admin.password.update');

Route::group([
    'as' => 'admin.',
    'middleware' => ['assign.guard:admin', 'admin'],
], function () {

    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::post('users/check-email', [UserController::class, 'checkEmail'])->name('users.check-email');
    Route::resource('users', UserController::class);

    // Companies CRUD & Files
    Route::resource('companies', CompanyController::class);
    Route::resource('companies.files', CompanyFileController::class)->only(['index', 'store', 'destroy']);

    // Profile settings
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('profile', [ProfileController::class, 'update'])->name('profile.update');

    // Chatbot routes
    Route::group([
        'prefix' => 'chatbot',
        'as' => 'chatbot.',
    ], function () {
        Route::get('conversations', [ChatbotController::class, 'getConversations'])->name('conversations');
        Route::get('conversations/{id}/messages', [ChatbotController::class, 'getMessages'])->name('conversations.messages');
        Route::post('conversations/send', [ChatbotController::class, 'sendMessage'])->name('conversations.send');
        Route::post('conversations/stream', [ChatbotController::class, 'streamMessage'])->name('conversations.stream');
        Route::delete('conversations/{id}', [ChatbotController::class, 'deleteConversation'])->name('conversations.delete');
    });

    // Company Chatbot routes
    Route::group([
        'prefix' => 'company-chatbot',
        'as' => 'company-chatbot.',
    ], function () {
        Route::get('/', [CompanyChatbotController::class, 'index'])->name('index');
        Route::get('conversations/{companyId}', [CompanyChatbotController::class, 'getConversations'])->name('conversations');
        Route::get('conversations/{id}/messages', [CompanyChatbotController::class, 'getMessages'])->name('conversations.messages');
        Route::post('conversations/send', [CompanyChatbotController::class, 'sendMessage'])->name('conversations.send');
        Route::post('conversations/stream', [CompanyChatbotController::class, 'streamMessage'])->name('conversations.stream');
        Route::delete('conversations/{id}', [CompanyChatbotController::class, 'deleteConversation'])->name('conversations.delete');
    });
});