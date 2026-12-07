<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\CompanyProfileController as AdminCompanyProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\OutletController as AdminOutletController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OutletController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - GIOI GROUP Company Profile & Backend CMS
|--------------------------------------------------------------------------
*/

// Halaman Publik
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services.index');
Route::get('/articles', [PageController::class, 'articles'])->name('articles.index');
Route::get('/articles/{slug}', [PageController::class, 'articleShow'])->name('articles.show');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery.index');
Route::get('/outlets', [OutletController::class, 'index'])->name('outlets.index');
Route::get('/outlets/{slug}', [OutletController::class, 'show'])->name('outlets.show');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Autentikasi Manual (Session + Hash)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Administrator (Dilindungi Middleware admin.auth)
Route::prefix('admin')
    ->name('admin.')
    ->middleware('admin.auth')
    ->group(function (): void {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('company-profiles', AdminCompanyProfileController::class);
        Route::resource('outlets', AdminOutletController::class);
        Route::resource('services', AdminServiceController::class);
        Route::resource('articles', AdminArticleController::class);
        Route::resource('galleries', AdminGalleryController::class);

        Route::get('/reports/outlets', [ReportController::class, 'outlets'])->name('reports.outlets');
        Route::get('/reports/outlets/pdf', [ReportController::class, 'outletsPdf'])->name('reports.outlets.pdf');
    });
