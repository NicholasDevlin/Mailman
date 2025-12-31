<?php

namespace App\Providers;

use App\Console\Kernel;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\HttpKernel\HttpKernel;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(HttpKernel::class, Kernel::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
