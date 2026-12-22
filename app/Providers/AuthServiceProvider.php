<?php

namespace App\Providers;

use App\Models\AssignPerimission;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {

        if (Schema::hasTable('assign_perimissions')) {
            AssignPerimission::all()->each(function ($permission) {
                Gate::define($permission->module_name, function ($user) use ($permission) {
                    return $user->assignPermissions($permission->id);
                });
            });
        }
    }
}
