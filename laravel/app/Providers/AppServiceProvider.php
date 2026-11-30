<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;
use Laravel\Passport\Passport;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);

        Passport::authorizationView(
            fn ($parameters) => Inertia::render('Auth/OAuth/Authorize', [
                'client' => $parameters['client']->only(['id', 'name']),
                'scopes' => $parameters['scopes'],
                'authToken' => $parameters['authToken'],
            ])
        );
    }
}
