<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * The model to policy mappings for the application.
     */
    protected $policies = [];

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
