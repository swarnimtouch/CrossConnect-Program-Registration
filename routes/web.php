<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DoctorRegistrationController;
use App\Http\Controllers\AdminController;

//Route::get('/', function () {
//    return view('welcome');
//});
Route::get('/', [DoctorRegistrationController::class, 'create']);
Route::post('/doctor-form', [DoctorRegistrationController::class, 'store'])->name('doctor.store');
Route::post('/check-unique', [DoctorRegistrationController::class, 'checkUnique'])->name('doctor.checkUnique');
Route::post('/doctor/check-quota',   [DoctorRegistrationController::class, 'checkQuota'])->name('doctor.checkQuota');  // ← NEW


Route::prefix('admin')->group(function () {
    Route::get('/login',  [AdminController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout',[AdminController::class, 'logout'])->name('admin.logout');
});

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard',       [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/doctors',         [AdminController::class, 'doctors'])->name('doctors.index');
    Route::get('/doctors/export',  [AdminController::class, 'doctors_export'])->name('doctors.export');
    Route::post('doctors/destroy/{id}', [AdminController::class, 'doctors_destroy'])->name('doctors.destroy');
});
