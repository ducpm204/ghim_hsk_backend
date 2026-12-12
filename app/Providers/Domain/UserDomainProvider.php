<?php

declare(strict_types=1);

namespace App\Providers\Domain;

use App\Domain\User\Domain\Repository\UserRepository;
use App\Domain\User\Infrastructure\DbUserInfrastructure;
use Illuminate\Support\ServiceProvider;

class UserDomainProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            UserRepository::class,
            DbUserInfrastructure::class
        );
    }
}
