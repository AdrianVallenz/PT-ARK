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

        // Team Members CRUD
        Route::get('/team', [AdminController::class, 'teamMembers'])->name('admin.team');
        Route::post('/team', [AdminController::class, 'teamMemberStore'])->name('admin.team.store');
        Route::put('/team/{id}', [AdminController::class, 'teamMemberUpdate'])->name('admin.team.update');
        Route::delete('/team/{id}', [AdminController::class, 'teamMemberDestroy'])->name('admin.team.destroy');

        // Cooperation Cities CRUD
        Route::get('/cooperation-cities', [AdminController::class, 'cooperationCities'])->name('admin.cooperation-cities');
        Route::post('/cooperation-cities', [AdminController::class, 'cooperationCityStore'])->name('admin.cooperation-cities.store');
        Route::put('/cooperation-cities/{id}', [AdminController::class, 'cooperationCityUpdate'])->name('admin.cooperation-cities.update');
        Route::delete('/cooperation-cities/{id}', [AdminController::class, 'cooperationCityDestroy'])->name('admin.cooperation-cities.destroy');

        // Cooperation Companies CRUD
        Route::get('/cooperation-companies', [AdminController::class, 'cooperationCompanies'])->name('admin.cooperation-companies');
        Route::post('/cooperation-companies', [AdminController::class, 'cooperationCompanyStore'])->name('admin.cooperation-companies.store');
        Route::put('/cooperation-companies/{id}', [AdminController::class, 'cooperationCompanyUpdate'])->name('admin.cooperation-companies.update');
        Route::delete('/cooperation-companies/{id}', [AdminController::class, 'cooperationCompanyDestroy'])->name('admin.cooperation-companies.destroy');

        // Cooperation Systems CRUD
        Route::get('/cooperation-systems', [AdminController::class, 'cooperationSystems'])->name('admin.cooperation-systems');
        Route::post('/cooperation-systems', [AdminController::class, 'cooperationSystemStore'])->name('admin.cooperation-systems.store');
        Route::put('/cooperation-systems/{id}', [AdminController::class, 'cooperationSystemUpdate'])->name('admin.cooperation-systems.update');
        Route::delete('/cooperation-systems/{id}', [AdminController::class, 'cooperationSystemDestroy'])->name('admin.cooperation-systems.destroy');

        // System Categories CRUD
        Route::post('/system-categories', [AdminController::class, 'systemCategoryStore'])->name('admin.system-category.store');
        Route::put('/system-categories/{id}', [AdminController::class, 'systemCategoryUpdate'])->name('admin.system-category.update');
        Route::delete('/system-categories/{id}', [AdminController::class, 'systemCategoryDestroy'])->name('admin.system-category.destroy');

        // Product Categories CRUD
        Route::post('/categories', [AdminController::class, 'categoryStore'])->name('admin.category.store');
        Route::put('/categories/{id}', [AdminController::class, 'categoryUpdate'])->name('admin.category.update');
        Route::post('/categories/update-order', [AdminController::class, 'categoryUpdateOrder'])->name('admin.category.update-order');
        Route::delete('/categories/{id}', [AdminController::class, 'categoryDestroy'])->name('admin.category.destroy');

        // Chat Management
        Route::get('/chats', [ChatController::class, 'index'])->name('admin.chats.index');
        Route::get('/chats/{chat}', [ChatController::class, 'show'])->name('admin.chats.show');
        Route::post('/chats/{chat}/message', [ChatController::class, 'adminMessage'])->name('admin.chats.message');
        Route::delete('/chats/{chat}', [ChatController::class, 'destroy'])->name('admin.chats.destroy');


    });
});
