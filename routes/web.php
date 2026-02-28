<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LogTugasController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\SiswaDashboardController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\PengumpulanTugasController;
use App\Http\Controllers\UserController;

Route::get('/login/guru', function () {
    return view('auth.login-guru');
})->name('login.guru');

Route::get('/login/siswa', function () {
    return view('auth.login-siswa');
})->name('login.siswa');

/**
 * Homepage
 */
Route::get('/', function () {
    return view('welcome');
});

/**
 * Dashboard (beda sesuai role)
 */
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/**
 * Semua user login
 */
Route::middleware(['auth'])->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // TEST role admin
    Route::middleware('role:admin')->get('/role-test', function () {
        return 'Role middleware OK 🔐';
    });

    /**
     * Log Tugas (Admin, Guru, Siswa)
     */
    Route::middleware('role:admin,guru,siswa')->group(function () {
        Route::get('/log-tugas', [LogTugasController::class, 'index'])->name('log-tugas.index');
    });

    /**
     * Log Tugas (Admin & Guru)
     */
    Route::middleware('role:admin,guru')->group(function () {
        Route::post('/log-tugas', [LogTugasController::class, 'store'])->name('log-tugas.store');
        Route::put('/log-tugas/{id}', [LogTugasController::class, 'update'])->name('log-tugas.update');
    });

    /**
     * Log Tugas (Admin saja) & Kelola Pengguna
     */
    Route::middleware('role:admin')->group(function () {
        Route::delete('/log-tugas/{id}', [LogTugasController::class, 'destroy'])->name('log-tugas.destroy');
        
        // Kelola Pengguna
        Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
        Route::put('/admin/users/{user}/role', [UserController::class, 'updateRole'])->name('admin.users.updateRole');
        Route::delete('/admin/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');
    });
});

use App\Http\Controllers\SiswaKelasController;

/**
 * Siswa Dashboard & Mapel
 */
Route::middleware(['auth','role:siswa'])->group(function () {
    Route::get('/siswa/dashboard', [SiswaDashboardController::class, 'index'])->name('siswa.dashboard');
    Route::get('/siswa/kelas', [SiswaKelasController::class, 'index'])->name('siswa.kelas.index');
    Route::post('/siswa/kelas/join', [SiswaKelasController::class, 'join'])->name('siswa.kelas.join');
    Route::get('/siswa/kelas/{kelas}', [SiswaKelasController::class, 'show'])->name('siswa.kelas.show');
    Route::get('/siswa/mapel/{mapel}', [SiswaDashboardController::class, 'show'])->name('siswa.mapel.show');

    // Kumpul tugas
    Route::post('/tugas/{tugas}/kumpul', [PengumpulanTugasController::class, 'store'])->name('tugas.kumpul');
    // Submit Log Tugas (jawaban siswa)
    Route::post('/siswa/log-tugas/{id}/submit', [SiswaKelasController::class, 'submitTugas'])->name('siswa.tugas.submit');
});

/**
 * Mapel (Admin & Guru)
 */
Route::middleware(['auth', 'role:admin,guru'])->group(function () {
    Route::get('/mapel', [MapelController::class, 'index'])->name('mapel.index');
    Route::post('/mapel', [MapelController::class, 'store'])->name('mapel.store');
    Route::get('/mapel/{id}', [MapelController::class, 'show'])->name('mapel.show');
    Route::put('/mapel/{id}', [MapelController::class, 'update'])->name('mapel.update');
    Route::delete('/mapel/{id}', [MapelController::class, 'destroy'])->name('mapel.destroy');
});

/**
 * Guru buat tugas
 */
use App\Http\Controllers\GuruKelasController;

Route::middleware(['auth','role:guru'])->group(function () {
    Route::get('/guru/kelas', [GuruKelasController::class, 'index'])->name('guru.kelas.index');
    Route::delete('/guru/kelas/{id}', [GuruKelasController::class, 'destroy'])->name('guru.kelas.destroy');
    Route::post('/tugas', [TugasController::class, 'store'])->name('tugas.store');
});

require __DIR__.'/auth.php';