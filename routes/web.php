<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PPDBController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminBeritaController;
use App\Http\Controllers\AdminBiayaController;
use App\Http\Controllers\AdminPromoBannerController;
use App\Http\Controllers\AdminEkstrakurikulerController;
use App\Http\Controllers\AdminTenagaPendidikController;
use App\Http\Controllers\SitemapController;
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
Route::get('/berita/{berita}', [HomeController::class, 'show'])->name('berita.show');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

// Halaman Form Pendaftaran
Route::get('/registrasi', [PPDBController::class, 'index'])->name('registrasi.index');
Route::post('/registrasi', [PPDBController::class, 'store'])->name('registrasi.store');

Route::middleware('auth')->patch('/profil', [ProfileController::class, 'update'])->name('user.profile.update');

// Halaman Dashboard Admin (Perlu Login)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/pendaftaran/export', [AdminController::class, 'exportRegistrations'])
        ->name('admin.registrasi.export');
    Route::patch('/pendaftaran/{registrasi}', [AdminController::class, 'updateRegistration'])
        ->name('admin.registrasi.update');
    Route::delete('/pendaftaran/{registrasi}', [AdminController::class, 'deleteRegistration'])
        ->name('admin.registrasi.delete');
    Route::post('/biaya', [AdminBiayaController::class, 'store'])->name('admin.biaya.store');
    Route::patch('/biaya/{biaya}', [AdminBiayaController::class, 'update'])->name('admin.biaya.update');
    Route::delete('/biaya/{biaya}', [AdminBiayaController::class, 'destroy'])->name('admin.biaya.delete');
    Route::post('/promo-banner', [AdminPromoBannerController::class, 'store'])->name('admin.promo-banner.store');
    Route::patch('/promo-banner/{promoBanner}', [AdminPromoBannerController::class, 'update'])
        ->name('admin.promo-banner.update');
    Route::delete('/promo-banner/{promoBanner}', [AdminPromoBannerController::class, 'destroy'])
        ->name('admin.promo-banner.delete');
    Route::post('/berita', [AdminBeritaController::class, 'store'])->name('admin.berita.store');
    Route::patch('/berita/{berita}', [AdminBeritaController::class, 'update'])->name('admin.berita.update');
    Route::delete('/berita/{berita}', [AdminBeritaController::class, 'destroy'])->name('admin.berita.delete');
    Route::post('/ekstrakurikuler', [AdminEkstrakurikulerController::class, 'store'])
        ->name('admin.ekstrakurikuler.store');
    Route::patch('/ekstrakurikuler/{ekstrakurikuler}', [AdminEkstrakurikulerController::class, 'update'])
        ->name('admin.ekstrakurikuler.update');
    Route::delete('/ekstrakurikuler/{ekstrakurikuler}', [AdminEkstrakurikulerController::class, 'destroy'])
        ->name('admin.ekstrakurikuler.delete');
    Route::post('/tenaga-pendidik', [AdminTenagaPendidikController::class, 'store'])
        ->name('admin.tenaga-pendidik.store');
    Route::patch('/tenaga-pendidik/{tenagaPendidik}', [AdminTenagaPendidikController::class, 'update'])
        ->name('admin.tenaga-pendidik.update');
    Route::delete('/tenaga-pendidik/{tenagaPendidik}', [AdminTenagaPendidikController::class, 'destroy'])
        ->name('admin.tenaga-pendidik.delete');
});

require __DIR__.'/auth.php';
