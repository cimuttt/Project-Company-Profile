<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik (frontend)
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/tentang', [PageController::class, 'about'])->name('about');
Route::get('/layanan', [ServiceController::class, 'index'])->name('services.index');
Route::get('/layanan/{service}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/berita', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/berita/{article}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/galeri', [PageController::class, 'gallery'])->name('gallery');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');

/*
|--------------------------------------------------------------------------
| Halaman administrator (backend)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    // Login: hanya untuk yang BELUM login
    Route::middleware('admin.guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])
            ->middleware('throttle:5,1') // maksimal 5 percobaan per menit
            ->name('login.submit');
    });

    // Semua halaman di bawah ini wajib login (dilindungi middleware admin.auth)
    Route::middleware('admin.auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', fn () => redirect()->route('admin.dashboard'));
        Route::get('/dashboard', DashboardController::class)->name('dashboard');

        // CRUD
        Route::resource('articles', AdminArticleController::class)->except('show');
        Route::resource('services', AdminServiceController::class)->except('show');
        Route::resource('galleries', AdminGalleryController::class)->except('show');
        Route::resource('profiles', CompanyProfileController::class)->except('show');
        Route::patch('profiles/{profile}/activate', [CompanyProfileController::class, 'activate'])
            ->name('profiles.activate');

        // Report PDF
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/services/pdf', [ReportController::class, 'services'])->name('reports.services');
        Route::get('/reports/articles/pdf', [ReportController::class, 'articles'])->name('reports.articles');
        Route::get('/reports/galleries/pdf', [ReportController::class, 'galleries'])->name('reports.galleries');
    });
});
