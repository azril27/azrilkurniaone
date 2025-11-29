<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\JabatanController;
use App\Http\Controllers\Admin\KaryawanController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\KaryawanHomeController;

// Redirect home based on auth status
Route::get('/', function () {
    if (auth()->check()) {
        $role = auth()->user()->role;
        return $role === 'admin' 
            ? redirect()->route('admin.dashboard')
            : redirect()->route('karyawan.dashboard');
    }
    return redirect('/login');
});

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::resource('jabatan', JabatanController::class);
    Route::resource('karyawan', KaryawanController::class);
});

// Employee Routes
Route::middleware(['auth', 'karyawan'])->prefix('karyawan')->name('karyawan.')->group(function () {
    Route::get('/dashboard', [KaryawanHomeController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [KaryawanHomeController::class, 'profile'])->name('profile');
    Route::post('/absen-hadir', [AbsensiController::class, 'absenHadir'])->name('absen-hadir');
    Route::post('/absen-pulang', [AbsensiController::class, 'absenPulang'])->name('absen-pulang');
    Route::post('/izin', [AbsensiController::class, 'izin'])->name('izin');
    Route::post('/sakit', [AbsensiController::class, 'sakit'])->name('sakit');
});
