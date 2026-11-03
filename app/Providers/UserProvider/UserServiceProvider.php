<?php

namespace App\Providers\UserProvider;

use App\Domain\Quiz\Infrastructure\DbQuizInfrastructure;
use App\Domain\Quiz\Repository\QuizRepository;
use Illuminate\Support\ServiceProvider;

class UserServiceProvider extends ServiceProvider
{
    public $bindings = [];

    public function register(): void
    {
        $this->app->bind(QuizRepository::class, DbQuizInfrastructure::class);
    }

    public function boot(): void {}
}
