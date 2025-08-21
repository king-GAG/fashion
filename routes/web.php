<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FashionController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;

// User Routes
Route::get('/', [FashionController::class, 'index'])->name('home');
Route::get('/product/{product}', [FashionController::class, 'show'])->name('product.show');
Route::get('/subcategories/{categoryId}', [FashionController::class, 'getSubcategories'])->name('subcategories.get');
Route::get('/filter-products', [FashionController::class, 'filterByCategory'])->name('products.filter');

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });
    
    Route::middleware('auth:admin')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('products', ProductController::class);
        Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
        Route::post('/categories/update-order', [App\Http\Controllers\Admin\CategoryController::class, 'updateOrder'])->name('categories.update-order');
        Route::resource('subcategories', App\Http\Controllers\Admin\SubcategoryController::class);
        Route::get('/categories/{category}/subcategories', [App\Http\Controllers\Admin\SubcategoryController::class, 'getByCategory'])->name('categories.subcategories');
        Route::resource('slider', App\Http\Controllers\Admin\SliderController::class);
        Route::get('/slider/bulk-upload', [App\Http\Controllers\Admin\SliderController::class, 'bulkUpload'])->name('slider.bulk-upload');
        Route::post('/slider/update-order', [App\Http\Controllers\Admin\SliderController::class, 'updateOrder'])->name('slider.update-order');
        // Profile
        Route::get('/profile', [App\Http\Controllers\Admin\ProfileController::class, 'index'])->name('profile');
        Route::put('/profile', [App\Http\Controllers\Admin\ProfileController::class, 'updateProfile'])->name('profile.update');
        Route::put('/profile/password', [App\Http\Controllers\Admin\ProfileController::class, 'updatePassword'])->name('profile.password');
        
        // Settings
        Route::get('/settings', [App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('settings');
        Route::post('/settings/admin', [App\Http\Controllers\Admin\SettingsController::class, 'updateAdminSettings'])->name('settings.admin');
        Route::post('/settings/header', [App\Http\Controllers\Admin\SettingsController::class, 'updateHeader'])->name('settings.header');
        Route::post('/settings/footer', [App\Http\Controllers\Admin\SettingsController::class, 'updateFooter'])->name('settings.footer');
        Route::post('/settings/theme-colors', [App\Http\Controllers\Admin\SettingsController::class, 'updateThemeColors'])->name('settings.theme-colors');
        
        // Catalog Settings (separate page)
        Route::get('/settings/catalog', [App\Http\Controllers\Admin\SettingController::class, 'catalog'])->name('settings.catalog');
        Route::post('/settings/catalog', [App\Http\Controllers\Admin\SettingController::class, 'updateCatalog'])->name('settings.catalog.update');
        Route::delete('/settings/icon', [App\Http\Controllers\Admin\SettingController::class, 'deleteIcon'])->name('settings.icon.delete');
        Route::post('/settings/store-icon', [App\Http\Controllers\Admin\SettingController::class, 'updateStoreIcon'])->name('settings.store-icon');
    });
});

Route::get('/test', function () {
    return '<html><head>@vite(["resources/css/app.css", "resources/js/app.js"])</head><body><h1>Test Page</h1></body></html>';
});
