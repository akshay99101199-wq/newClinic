<?php

namespace App\Providers;

use App\interface\CompanyInterface;
use App\interface\RoleInterface;
use App\Repo\CompanyRepo;
use App\Repo\RoleRepo;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CompanyInterface::class,CompanyRepo::class);
        $this->app->bind(RoleInterface::class,RoleRepo::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
