<?php

declare(strict_types=1);

namespace App\Providers\Domain;

use App\Domain\Quiz\Domain\Repository\QuizRepository;
use App\Domain\Quiz\Infrastructure\DbQuizInfrastructure;
use Illuminate\Support\ServiceProvider;

class QuizDomainProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            QuizRepository::class,
            DbQuizInfrastructure::class
        );
    }
}
