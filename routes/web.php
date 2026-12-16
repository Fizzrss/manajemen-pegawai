<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartemenController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\PegawaiController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Redirect root sesuai status autentikasi
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Route Autentikasi (Tamu)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Route Internal Terproteksi Auth
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Data Pegawai (CRUD)
    Route::resource('pegawai', PegawaiController::class);

    // Data Master: Jabatan
    Route::resource('jabatan', JabatanController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    // Data Master: Departemen
    Route::resource('departemen', DepartemenController::class)
        ->parameters(['departemen' => 'departemen'])
        ->only(['index', 'store', 'update', 'destroy']);

    // Pengaturan Akun Admin
    Route::get('/pengaturan-akun', [AccountController::class, 'index'])->name('account.index');
    Route::put('/pengaturan-akun/profil', [AccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::put('/pengaturan-akun/password', [AccountController::class, 'updatePassword'])->name('account.password.update');
});
