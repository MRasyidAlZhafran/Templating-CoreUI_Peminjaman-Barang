<?php
// routes/web.php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {

    // ==================== BREEZE PROFILE ROUTES ====================
    // ✅ Tambahkan ini untuk Breeze profile
    Route::get('/profile/breeze', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile/breeze', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/breeze', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ==================== CUSTOM PROFILE ROUTES ====================
    Route::get('/profile', [UserController::class, 'profile'])->name('profile.user');
    Route::post('/profile', [UserController::class, 'updateProfile'])->name('profile.user.update');

    // ==================== CRUD ROUTES ====================
    Route::resource('barang', BarangController::class);
    Route::resource('peminjaman', PeminjamanController::class);
    Route::patch('/peminjaman/{id}/kembalikan', [PeminjamanController::class, 'kembalikan'])
        ->name('peminjaman.kembalikan');
    Route::patch('/peminjaman/{id}/tolak', [PeminjamanController::class, 'tolakKembalikan'])
        ->name('peminjaman.tolak');
    Route::resource('users', UserController::class);

    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/login');
    })->name('logout');
});

require __DIR__ . '/auth.php';
