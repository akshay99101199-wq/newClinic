<?php

namespace App\Providers;

use App\Contracts\DepartmentRepositoryInterface;
use App\Contracts\FinancialYearRepositoryInterface;
use App\Contracts\GroupRepositoryInterface;
use App\Contracts\LabTestCategoryInterface;
use App\Contracts\LedgerRepositoryInterface;
use App\Contracts\OpdCustomerRepositoryInterface;
use App\interface\CompanyInterface;
use App\interface\EmployeeInterface;
use App\interface\RoleInterface;
use App\Repo\CompanyRepo;
use App\Repo\DepartmentRepo;
use App\Repo\EmployeeRepo;
use App\Repo\FinancialYearRepo;
use App\Repo\GroupMasterRepo;
use App\Repo\LabTestCategoryRepo;
use App\Repo\LedgerRepo;
use App\Repo\OpdCustomerRepo;
use App\Repo\RoleRepo;
use Illuminate\Support\Facades\Schema;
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
        $this->app->bind(EmployeeInterface::class,EmployeeRepo::class);
        $this->app->bind(DepartmentRepositoryInterface::class,DepartmentRepo::class);
        $this->app->bind(FinancialYearRepositoryInterface::class,FinancialYearRepo::class);
        $this->app->bind(GroupRepositoryInterface::class,GroupMasterRepo::class);
        $this->app->bind(LedgerRepositoryInterface::class,LedgerRepo::class);
        $this->app->bind(OpdCustomerRepositoryInterface::class,OpdCustomerRepo::class);
        $this->app->bind(LabTestCategoryInterface::class,LabTestCategoryRepo::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);
    }
}
