<?php

use App\Http\Controllers\Pendaftaran\AdminRegistrationController;
use App\Http\Controllers\Pendaftaran\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:mahasiswa'])->prefix('pendaftaran')->name('pendaftaran.')->group(function () {
    Route::get('/', [RegistrationController::class, 'index'])->name('index');
    Route::post('/', [RegistrationController::class, 'store'])->name('store');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin/pendaftaran')->name('admin.pendaftaran.')->group(function () {
    Route::get('/', [AdminRegistrationController::class, 'index'])->name('index');
    Route::post('/', [AdminRegistrationController::class, 'store'])->name('store');
    Route::delete('/{registration}', [AdminRegistrationController::class, 'destroy'])->name('destroy');
});
