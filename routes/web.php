<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\CheckRole;

/*
|--------------------------------------------------------------------------
| Halaman Publik (Landing Page)
|--------------------------------------------------------------------------
*/

// Landing page untuk user biasa
Route::get('/', [HomeController::class, 'index'])->name('landing');

// Pages statis
Route::get('/about', [HomeController::class, 'showPage'])->name('about')->defaults('slug', 'about');
Route::get('/service', [HomeController::class, 'showPage'])->name('service')->defaults('slug', 'service');
Route::get('/contact', [HomeController::class, 'showPage'])->name('contact')->defaults('slug', 'contact');
Route::post('/contact', [HomeController::class, 'storeContact'])->name('contact.store');

/*
|--------------------------------------------------------------------------
| Halaman Admin
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', CheckRole::class.':admin']) // hanya admin yang bisa akses
    ->group(function () {

        // Dashboard Admin
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

        // Pages Management
        Route::prefix('pages')->name('page.')->group(function () {
            Route::get('/', [AdminController::class, 'listPages'])->name('index');
            Route::get('/create', [AdminController::class, 'createPage'])->name('create');
            Route::post('/', [AdminController::class, 'storePage'])->name('store');
            Route::get('/{id}/edit', [AdminController::class, 'editPage'])->name('edit');
            Route::put('/{id}', [AdminController::class, 'updatePage'])->name('update');
        });

        // Services Management
        Route::prefix('services')->name('service.')->group(function () {
            Route::get('/', [AdminController::class, 'listServices'])->name('index');
            Route::get('/create', [AdminController::class, 'createService'])->name('create');
            Route::post('/', [AdminController::class, 'storeService'])->name('store');
            Route::get('/{id}/edit', [AdminController::class, 'editService'])->name('edit');
            Route::put('/{id}', [AdminController::class, 'updateService'])->name('update');
            Route::delete('/{id}', [AdminController::class, 'destroyService'])->name('destroy');
        });

        // Visitors Log
        Route::get('/visitors', [AdminController::class, 'listVisitors'])->name('visitor.index');
    });

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
