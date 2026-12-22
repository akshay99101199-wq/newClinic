<?php

namespace App\Providers;

use App\Models\AssignPerimission;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{ protected $policies = [
        AssignPermission::class => AssignPermissionPolicy::class,
        BranchMaster::class => BranchMasterPolicy::class,
        Employee::class => EmployeePolicy::class,
        EmployeeMaster::class => EmployeeMasterPolicy::class,
        FinancialYear::class => FinacialYearPolicy::class,
        GroupMaster::class => GroupMasterPolicy::class,
        LedgerMaster::class => LedgerMasterPolicy::class,
        RoleMaster::class => RoleMasterPolicy::class,
        UserPermission::class => UserPermissionPolicy::class,
        UserRole::class => UserRolePolicy::class,
    ];
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        if (Schema::hasTable('assign_perimissions')) {
            AssignPerimission::all()->each(function ($permission) {
                Gate::define($permission->module_name, function ($user) use ($permission) {
                    return $user->assignPermissions($permission->id);
                });
            });
        }
    }
}
