<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\KostController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// ROUTE SUPERADMIN
Route::middleware(['auth', 'superadmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');

    // Route Edit Kost khusus Admin
    Route::get('/kosts/{kost}/edit', [AdminController::class, 'editKost'])->name('kosts.edit');
    Route::patch('/kosts/{kost}', [AdminController::class, 'updateKost'])->name('kosts.update');
    
    // Tambahkan ini di dalam group middleware superadmin yang sudah ada
Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
Route::patch('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update'); // Tambahkan ini
Route::get('/users/{user}/kosts', [AdminController::class, 'userKosts'])->name('users.kosts');
    
    Route::get('/kosts', [AdminController::class, 'allKosts'])->name('kosts.index');
    Route::delete('/kosts/{kost}', [AdminController::class, 'destroyKost'])->name('kosts.destroy');
    
    // (Opsional) Jika superadmin ingin mengedit kost milik user, Anda bisa 
    // me-reuse rute KostController dengan mematikan pengecekan user_id di policy/controller-nya.
});

// Halaman Publik & Pencarian Kost (Tanpa Login)
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/kost/detail/{kost}', [PublicController::class, 'show'])->name('kost.show.public');

// Halaman Dashboard & CRUD Kost (Harus Login)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [KostController::class, 'index'])->name('dashboard');
    Route::resource('kost', KostController::class)->except(['index', 'show']);
});

// Otomatis dari Laravel Breeze
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';