<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Routes
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/tentang-kami', [PublicController::class, 'about'])->name('about');
Route::get('/produk', [PublicController::class, 'products'])->name('products.index');
Route::get('/produk/{product:slug}', [PublicController::class, 'productShow'])->name('products.show');
Route::get('/kontak', [PublicController::class, 'contact'])->name('contact');
Route::post('/kontak/kirim', [PublicController::class, 'contactSubmit'])->name('contact.submit');
Route::get('/kota-kerjasama', [PublicController::class, 'kotaKerjasama'])->name('stats.cities');
Route::get('/perusahaan-kerjasama', [PublicController::class, 'perusahaanKerjasama'])->name('stats.companies');
Route::get('/sistem-terpasang', [PublicController::class, 'sistemTerpasang'])->name('stats.systems');

// Chat API (Public)
Route::post('/chat/send', [ChatController::class, 'sendMessage'])->name('chat.send');

// Admin Login (Public access with ark.co.id email)
Route::get('/admin-login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin-login', [AuthController::class, 'adminLogin'])->name('admin.login.submit');

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.submit');
});

// Authenticated Routes (User & Admin)
Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
    
    // Regular User Dashboard
    Route::get('/dashboard', [AdminController::class, 'userDashboard'])->name('user.dashboard');
    Route::post('/profil/update', [AuthController::class, 'updateProfile'])->name('user.profile.update');

    // Admin Dashboard Routes (Protected by AdminMiddleware)
    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');
        
        // Product CRUD
        Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
        Route::post('/products', [AdminController::class, 'productStore'])->name('admin.product.store');
        Route::put('/products/{id}', [AdminController::class, 'productUpdate'])->name('admin.product.update');
        Route::delete('/products/{id}', [AdminController::class, 'productDestroy'])->name('admin.product.destroy');
        
        // Contact Inbox Manager
        Route::get('/inbox', [AdminController::class, 'inbox'])->name('admin.inbox');
        Route::post('/inbox/{id}/toggle', [AdminController::class, 'inboxMarkRead'])->name('admin.inbox.toggle');
        Route::post('/inbox/{id}/reply', [AdminController::class, 'inboxReply'])->name('admin.inbox.reply');
        Route::delete('/inbox/{id}', [AdminController::class, 'inboxDestroy'])->name('admin.inbox.destroy');
        
        // System Settings
        Route::get('/settings', [AdminController::class, 'settings'])->name('admin.settings');
        Route::post('/settings', [AdminController::class, 'settingsUpdate'])->name('admin.settings.update');

        // Partner Logos (Marquee)
        Route::get('/partners', [AdminController::class, 'partners'])->name('admin.partners');
        Route::post('/partners', [AdminController::class, 'partnerStore'])->name('admin.partner.store');
        Route::put('/partners/{id}', [AdminController::class, 'partnerUpdate'])->name('admin.partner.update');
        Route::delete('/partners/{id}', [AdminController::class, 'partnerDestroy'])->name('admin.partner.destroy');


        // Product Categories CRUD
        Route::post('/categories', [AdminController::class, 'categoryStore'])->name('admin.category.store');
        Route::put('/categories/{id}', [AdminController::class, 'categoryUpdate'])->name('admin.category.update');
        Route::post('/categories/update-order', [AdminController::class, 'categoryUpdateOrder'])->name('admin.category.update-order');
        Route::delete('/categories/{id}', [AdminController::class, 'categoryDestroy'])->name('admin.category.destroy');



    });
});
