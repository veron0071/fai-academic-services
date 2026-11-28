<?php

use App\Http\Controllers\AcademicServiceController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Public Portal Layanan Mahasiswa FAI
Route::get('/', [AcademicServiceController::class, 'index'])->name('services.index');
Route::get('/layanan/{slug}', [AcademicServiceController::class, 'showForm'])->name('services.apply');
Route::post('/layanan/{slug}', [AcademicServiceController::class, 'store'])->name('services.store');
Route::get('/sukses/{ticket}', [AcademicServiceController::class, 'success'])->name('services.success');
Route::get('/lacak', [AcademicServiceController::class, 'tracking'])->name('services.tracking');
Route::post('/api/verify-nim', [AcademicServiceController::class, 'verifyNim'])
    ->middleware('throttle:30,1')
    ->name('api.verify-nim');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Admin Panel FAI
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [AcademicServiceController::class, 'admin'])->name('index');
    Route::post('/update/{id}', [AcademicServiceController::class, 'adminUpdate'])->name('update');
});
