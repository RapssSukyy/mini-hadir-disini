<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AdminSessionController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AdminSessionController::class, 'create'])->name('login');
    Route::post('/login', [AdminSessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AdminSessionController::class, 'destroy'])->name('logout');
    Route::get('/', [AbsensiController::class, 'index'])->name('dashboard');
    Route::get('/anggota', [AbsensiController::class, 'members'])->name('members');
    Route::post('/anggota', [AbsensiController::class, 'store'])->name('members.store');
    Route::get('/anggota/{member}/edit', [AbsensiController::class, 'edit'])->name('members.edit');
    Route::put('/anggota/{member}', [AbsensiController::class, 'update'])->name('members.update');
    Route::delete('/anggota/{member}', [AbsensiController::class, 'destroy'])->name('members.destroy');
    Route::post('/absensi/{member}/check-in', [AbsensiController::class, 'checkIn'])->name('checkin');
    Route::post('/absensi/{member}/check-out', [AbsensiController::class, 'checkOut'])->name('checkout');
    Route::get('/rekap', [AbsensiController::class, 'report'])->name('report');
    Route::get('/rekap/export', [AbsensiController::class, 'export'])->name('export');
});
