<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return redirect('/login'); // Redirect awal ke login
});

Auth::routes(); // Login, Register (Default role 'guest')

// --- AREA GUEST (Pelamar) ---
// Hanya bisa diakses user dengan role 'guest'
Route::middleware(['auth', 'role:guest'])->group(function () {
    Route::get('/home', [GuestController::class, 'index'])->name('home'); // Lihat Lowongan
    Route::get('/apply/{id}', [GuestController::class, 'show'])->name('apply.show'); // Form Lamar
    Route::post('/apply', [GuestController::class, 'store'])->name('apply.store'); // Simpan Lamaran
});

// --- AREA ADMIN (Pengelola) ---
// Hanya bisa diakses user dengan role 'admin'
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    
    Route::get('/dashboard', [AdminController::class, 'indexVacancy'])->name('admin.dashboard');

    // 1. CRUD MASTER LOWONGAN (Sesuai Soal: Akses Penuh CRUD)
    Route::get('/vacancies', [AdminController::class, 'indexVacancy'])->name('admin.vacancies');
    Route::post('/vacancies', [AdminController::class, 'storeVacancy'])->name('admin.vacancies.store');
    Route::get('/vacancies/{id}/edit', [AdminController::class, 'editVacancy'])->name('admin.vacancies.edit');
    Route::put('/vacancies/{id}', [AdminController::class, 'updateVacancy'])->name('admin.vacancies.update');
    Route::delete('/vacancies/{id}', [AdminController::class, 'destroyVacancy'])->name('admin.vacancies.destroy');

    // 2. APPROVAL PENDAFTAR (Sesuai Soal: Seleksi Accept/Reject)
    Route::get('/approval', [AdminController::class, 'indexRegistrants'])->name('admin.approval');
    Route::post('/approval/{id}', [AdminController::class, 'updateStatus'])->name('admin.approval.update');

    // 3. REPORT (Sesuai Soal: Semua Laporan)
    Route::get('/report', [AdminController::class, 'report'])->name('admin.report');
});