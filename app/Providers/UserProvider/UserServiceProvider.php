<?php

namespace App\Providers\UserProvider;

use App\Domain\Dialogue\Infrastructure\DbDialogueInfrastructure;
use App\Domain\Dialogue\Repository\DialogueRepository;
use App\Domain\Quiz\Infrastructure\DbQuizInfrastructure;
use App\Domain\Quiz\Repository\QuizRepository;
use Illuminate\Support\ServiceProvider;

class UserServiceProvider extends ServiceProvider
{
    public $bindings = [];

    public function register(): void
    {
        $this->app->bind(QuizRepository::class, DbQuizInfrastructure::class);
        $this->app->bind(DialogueRepository::class, DbDialogueInfrastructure::class);
    }

    public function boot(): void {}
}
