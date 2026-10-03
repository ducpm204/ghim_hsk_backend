<?php

namespace App\Providers\UserProvider;

use App\Domain\Quiz\Repository\QuizRepository;
use App\Domain\Quiz\Infrastructure\DbQuizInfrastructure;
use App\Providers\AppServiceProvider;

class UserServiceProvider extends AppServiceProvider
{
    public $bindings = [];


    public function register(): void
    {
        $this->app->bind(
            \App\Domain\User\Repository\UserRepository::class,
            \App\Domain\User\Infrastructure\UserInfrastructure::class
        );
        $this->app->bind(QuizRepository::class, DbQuizInfrastructure::class);
    }

    public function boot(): void
    {

    }

}