<?php

namespace App\Providers;

use App\Auth\SmartCityGuard;
use App\Auth\SmartCityUserProvider;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Auth;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        Auth::provider('smartcity', function () {
            return new SmartCityUserProvider;
        });

        Auth::extend('smartcity', function ($app, $name, array $config) {
            return new SmartCityGuard(
                Auth::createUserProvider($config['provider']),
                $app['request'],
            );
        });
    }
}
