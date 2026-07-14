<?php

namespace App\Providers;

use App\Services\Car;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton('car', function () {
            return new Car;
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

         Paginator::useBootstrapFive();
    //    dump("Step 3 => Service Provider");
        
    }
}
