<?php

use App\Http\Controllers\Admin\AppointmentAdminController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public site
|--------------------------------------------------------------------------
| A single scrolling landing page with the appointment booking form.
*/

Route::view('/', 'home')->name('home');
Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');

/*
|--------------------------------------------------------------------------
| Admin panel (authenticated staff only)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AppointmentAdminController::class, 'index'])->name('appointments.index');
    Route::patch('/appointments/{appointment}/status', [AppointmentAdminController::class, 'updateStatus'])->name('appointments.status');
    Route::delete('/appointments/{appointment}', [AppointmentAdminController::class, 'destroy'])->name('appointments.destroy');
});

// Breeze redirects here after login; send staff straight to the admin panel.
Route::redirect('/dashboard', '/admin')->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
