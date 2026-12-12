<?php

namespace App\Providers;

use App\Providers\Domain\DialogueDomainProvider;
use App\Providers\Domain\QuizDomainProvider;
use App\Providers\Domain\UserDomainProvider;
use App\Repositories\Admin\AdminInterface;
use App\Repositories\Admin\AdminRepository;
use App\Repositories\Quiz\QuizInterface;
use App\Repositories\Quiz\QuizRepository;
use App\Repositories\Topic\TopicInterface;
use App\Repositories\Topic\TopicRepository;
use App\Repositories\User\UserInterface;
use App\Repositories\User\UserRepository;
use Carbon\CarbonImmutable;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->register(UserDomainProvider::class);
        $this->app->register(QuizDomainProvider::class);
        $this->app->register(DialogueDomainProvider::class);

        $this->app->bind(
            UserInterface::class,
            UserRepository::class
        );
        $this->app->bind(
            AdminInterface::class,
            AdminRepository::class
        );
        $this->app->bind(
            QuizInterface::class,
            QuizRepository::class
        );
        $this->app->bind(TopicInterface::class, TopicRepository::class);

    }

    public function boot(): void
    {
        JsonResource::withoutWrapping();
        $this->configureDefaults();
        $this->loadTranslationsFrom(resource_path('lang'), 'admin');
        RateLimiter::for('admin-login', function (Request $request): array {
            $email = $request->input('email');

            return [
                Limit::perMinute(30)->by($request->ip()),
                Limit::perMinute(5)->by($request->ip().'|'.(is_string($email) ? Str::lower($email) : '')),
            ];
        });
        RateLimiter::for('admin-password', fn (Request $request) => Limit::perMinute(3)->by($request->ip()));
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
