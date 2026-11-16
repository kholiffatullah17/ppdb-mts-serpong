<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PPDBController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminBeritaController;
use App\Http\Controllers\AdminTenagaPendidikController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Halaman Utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman Form Pendaftaran
Route::get('/registrasi', [PPDBController::class, 'index'])->name('registrasi.index');
Route::post('/registrasi', [PPDBController::class, 'store'])->name('registrasi.store');

Route::middleware('auth')->patch('/profil', [ProfileController::class, 'update'])->name('user.profile.update');

// Halaman Dashboard Admin (Perlu Login)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::patch('/pendaftaran/{registrasi}', [AdminController::class, 'updateRegistration'])
        ->name('admin.registrasi.update');
    Route::delete('/pendaftaran/{registrasi}', [AdminController::class, 'deleteRegistration'])
        ->name('admin.registrasi.delete');
    Route::post('/berita', [AdminBeritaController::class, 'store'])->name('admin.berita.store');
    Route::patch('/berita/{berita}', [AdminBeritaController::class, 'update'])->name('admin.berita.update');
    Route::delete('/berita/{berita}', [AdminBeritaController::class, 'destroy'])->name('admin.berita.delete');
    Route::post('/tenaga-pendidik', [AdminTenagaPendidikController::class, 'store'])
        ->name('admin.tenaga-pendidik.store');
    Route::patch('/tenaga-pendidik/{tenagaPendidik}', [AdminTenagaPendidikController::class, 'update'])
        ->name('admin.tenaga-pendidik.update');
    Route::delete('/tenaga-pendidik/{tenagaPendidik}', [AdminTenagaPendidikController::class, 'destroy'])
        ->name('admin.tenaga-pendidik.delete');
});

require __DIR__.'/auth.php';
