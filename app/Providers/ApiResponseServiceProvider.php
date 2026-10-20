<?php

namespace App\Providers;

use Illuminate\Support\Facades\Response;
use Illuminate\Support\ServiceProvider;

class ApiResponseServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Response::macro('apiUnprocessableEntity', function (array $errors) {
            return response()->json([
                'message' => 'Validation failed.',
                'errors' => $errors,
                'status_code' => \Illuminate\Http\Response::HTTP_UNPROCESSABLE_ENTITY,
            ],
                \Illuminate\Http\Response::HTTP_UNPROCESSABLE_ENTITY);
        });
    }
}
