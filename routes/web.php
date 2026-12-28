<?php

use App\Http\Controllers\Admin\CommonController;
use App\Http\Controllers\Admin\Customer\OpdAppointmentController;
use App\Http\Controllers\Admin\Customer\IpdAppointmentController;
use App\Http\Controllers\Admin\HRM\CompanyController;
use App\Http\Controllers\Admin\HRM\DepartmentController;
use App\Http\Controllers\Admin\HRM\EmployeeController;
use App\Http\Controllers\Admin\HRM\RoleController;
use App\Http\Controllers\Admin\Lab\LaboratoryController;
use App\Http\Controllers\Admin\Master\MastersController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;




Route::get('login',[UserController::class,'index'])->name('login');
Route::get('forgetindex',[UserController::class,'forgetIndex'])->name('forgetindex');
Route::post('authreset',[UserController::class,'resetPassword'])->name('authreset');
Route::get('error404',[UserController::class,'error404'])->name('error404');
Route::get('error500',[UserController::class,'error500'])->name('error500');
Route::post('authLogin',[UserController::class,'authLogin'])->name('authLogin');
// Route::post('resendotp',[UserController::class,'resendOtp'])->name('resendotp');

Route::prefix('admin')->middleware('admin')->group(function () {
    Route::get('home',[UserController::class,'dashboard'])->name('home');
    Route::get('profile',[UserController::class,'userProfile'])->name('profile');
    Route::get('logout',[UserController::class,'logout'])->name('logout');

    Route::any('assignpermissions', [EmployeeController::class, 'assignPermissions'])->name('assignpermissions');

    Route::get('pages/{type}/{id?}', [CommonController::class, 'viewPages'])->name('pages');
    // Route::get('pages/{type}/{id?}',[CommonController::class,'viewPages'])->name('pages');
    Route::post('master/fetch/{type}/{id?}/{returntype?}', [CommonController::class, 'fetchData'])->name('master');

    //_____Company Routes
    Route::post('company',[CompanyController::class,'companyStoreUpdate'])->name('company');

    //____Role
    Route::post('roleindex', [RoleController::class, 'roleIndex'])->name('roleindex');

    //______Department
    Route::post('department',[DepartmentController::class,'departmentUpdateCreate'])->name('department');

    //________Employee
    Route::post('employee',[EmployeeController::class,'employeeUpdateOrCreate'])->name('employee');

    //________Masters
    Route::post('financialyear', [MastersController::class, 'financialYearMasters'])->name('financialyear');
    Route::post('groups', [MastersController::class, 'groupMasters'])->name('groups');
    Route::post('ledgers', [MastersController::class, 'ledgerMasters'])->name('ledgers');

    //____Appointments // OPD
    Route::post('appointments',[OpdAppointmentController::class,'opdAppointments'])->name('appointments');

    //____Laboratory
    Route::post('laboratory',[LaboratoryController::class,'allLabesData'])->name('laboratory');
    Route::post('labdelete',[LaboratoryController::class,'labDelete'])->name('labdelete');
    
    // IPD Routes
    Route::get('ipd/{type}', [IpdAppointmentController::class, 'ipdPages'])->name('ipd.pages');
    Route::post('ipdappointments',[IpdAppointmentController::class,'ipdAppointments'])->name('ipdappointments');

});



