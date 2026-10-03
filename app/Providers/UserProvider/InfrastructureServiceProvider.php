<?php

declare(strict_types=1);

namespace App\Providers\UserProvider;

use App\Domain\User\Repository\UserRepository;
use App\Domain\User\Infrastructure\UserInfrastructure;
use Illuminate\Support\ServiceProvider;

final class InfrastructureServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserRepository::class, UserInfrastructure::class);
    }

    public function boot(): void
    {
    }
}
