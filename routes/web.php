<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;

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


});



