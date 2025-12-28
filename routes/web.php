<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\HeroImageController;

use App\Http\Controllers\Admin\ProductCategoryController;
use App\Http\Controllers\Admin\ProductItemController;

use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;

/*
|--------------------------------------------------------------------------
| FRONTEND (PUBLIC)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| PUBLIC - NEWS
|--------------------------------------------------------------------------
*/
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');

/*
|--------------------------------------------------------------------------
| PUBLIC PAGES (LEGACY)
|--------------------------------------------------------------------------
*/
Route::get('/detail', function () {
    return redirect()->to(route('home') . '#berita');
})->name('detail');

/*
|--------------------------------------------------------------------------
| ADMIN AUTH (LOGIN / LOGOUT)
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.process');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

/*
|--------------------------------------------------------------------------
| ADMIN AREA (PROTECTED)
|--------------------------------------------------------------------------
*/
Route::middleware('admin.auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Settings
        Route::get('/settings', [SettingController::class, 'index'])->name('settings');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

        // Hero Images CRUD
        Route::get('/hero/images', [HeroImageController::class, 'index'])->name('hero.images');
        Route::post('/hero/images', [HeroImageController::class, 'store'])->name('hero.images.store');
        Route::put('/hero/images/{heroImage}', [HeroImageController::class, 'update'])->name('hero.images.update');
        Route::delete('/hero/images/{heroImage}', [HeroImageController::class, 'destroy'])->name('hero.images.destroy');
        Route::post('/hero/images/reorder', [HeroImageController::class, 'reorder'])->name('hero.images.reorder');

        // Profil Cabang (Dashboard terpisah)
        Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
        Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

        // Produk & Layanan
        Route::get('/products', [ProductCategoryController::class, 'index'])->name('products.index');
        Route::get('/products/create', [ProductCategoryController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductCategoryController::class, 'store'])->name('products.store');
        Route::get('/products/{category}/edit', [ProductCategoryController::class, 'edit'])->name('products.edit');
        Route::put('/products/{category}', [ProductCategoryController::class, 'update'])->name('products.update');
        Route::delete('/products/{category}', [ProductCategoryController::class, 'destroy'])->name('products.destroy');

        // Items per kategori
        Route::post('/products/{category}/items', [ProductItemController::class, 'store'])->name('products.items.store');
        Route::put('/products/items/{item}', [ProductItemController::class, 'update'])->name('products.items.update');
        Route::delete('/products/items/{item}', [ProductItemController::class, 'destroy'])->name('products.items.destroy');

        /*
        |--------------------------------------------------------------------------
        | NEWS (ADMIN CRUD)
        |--------------------------------------------------------------------------
        | Penting: /news/create harus di atas /news/{news}
        */
        Route::get('/news', [AdminNewsController::class, 'index'])->name('news.index');
        Route::get('/news/create', [AdminNewsController::class, 'create'])->name('news.create');
        Route::post('/news', [AdminNewsController::class, 'store'])->name('news.store');

        Route::get('/news/{news}/edit', [AdminNewsController::class, 'edit'])->name('news.edit');
        Route::put('/news/{news}', [AdminNewsController::class, 'update'])->name('news.update');
        Route::delete('/news/{news}', [AdminNewsController::class, 'destroy'])->name('news.destroy');
    });
