<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * The event to listener mappings for the application.
     */
    protected $listen = [];

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
