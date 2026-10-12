<?php

namespace App\Providers;

use App\Repositories\Admin\AdminInterface;
use App\Repositories\Admin\AdminRepository;
use App\Repositories\Company\CompanyRepository;
use App\Repositories\Company\CompanyRepositoryInterface;
use App\Repositories\CompanyChatbot\CompanyChatbotRepository;
use App\Repositories\CompanyChatbot\CompanyChatbotRepositoryInterface;
use App\Repositories\CompanyFile\CompanyFileRepository;
use App\Repositories\CompanyFile\CompanyFileRepositoryInterface;
use App\Repositories\User\UserInterface;
use App\Repositories\User\UserRepository;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Carbon\CarbonImmutable;
use Illuminate\Validation\Rules\Password;


class AppServiceProvider extends ServiceProvider
{

    public function register(): void
    {
        $this->app->bind(
            UserInterface::class,
            UserRepository::class
        );
        $this->app->bind(
            AdminInterface::class,
            AdminRepository::class
        );
        $this->app->bind(
            CompanyRepositoryInterface::class,
            CompanyRepository::class
        );
        $this->app->bind(
            CompanyFileRepositoryInterface::class,
            CompanyFileRepository::class
        );
        $this->app->bind(
            CompanyChatbotRepositoryInterface::class,
            CompanyChatbotRepository::class
        );

    }

    public function boot(): void
    {
        $this->configureDefaults();
    }
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}