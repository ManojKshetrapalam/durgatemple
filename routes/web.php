<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TempleController;
use App\Http\Controllers\FestivalController;
use App\Http\Controllers\DarshanController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\PagesController;

// 1. Guest & Public Routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/temples', [TempleController::class, 'index'])->name('temples.index');
Route::get('/temples/{id}', [TempleController::class, 'show'])->name('temples.show');
Route::get('/festivals', [FestivalController::class, 'index'])->name('festivals.index');
Route::get('/pages/{key}', [PagesController::class, 'show'])->name('pages.show');

// 2. Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/recover-password', [AuthController::class, 'recoverPassword'])->name('password.recover');
Route::post('/recover-password', [AuthController::class, 'recoverPassword']);
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// 3. Devotee Authenticated Routes
Route::middleware(['auth'])->group(function () {
    Route::match(['get', 'post'], '/profile', [AuthController::class, 'profile'])->name('profile');
    Route::match(['get', 'post'], '/change-password', [AuthController::class, 'changePassword'])->name('password.change');

    Route::get('/bookings', [DarshanController::class, 'index'])->name('devotee.bookings.index');
    Route::post('/bookings', [DarshanController::class, 'store'])->name('devotee.bookings.store');

    Route::get('/donations', [DonationController::class, 'index'])->name('devotee.donations.index');
    Route::post('/donations', [DonationController::class, 'store'])->name('devotee.donations.store');

    // 4. Administrative Routes (Shared Staff Space with Nested Admin Restrictions)
    Route::middleware(['staff'])->prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        
        // Temples (Shared index & edit, Admin-only create & destroy)
        Route::get('/temples', [TempleController::class, 'index'])->name('admin.temples.index');
        Route::get('/temples/{id}/edit', [TempleController::class, 'edit'])->name('admin.temples.edit');
        Route::put('/temples/{id}', [TempleController::class, 'update'])->name('admin.temples.update');

        Route::middleware(['admin'])->group(function () {
            Route::get('/temples/create', [TempleController::class, 'create'])->name('admin.temples.create');
            Route::post('/temples', [TempleController::class, 'store'])->name('admin.temples.store');
            Route::delete('/temples/{id}', [TempleController::class, 'destroy'])->name('admin.temples.destroy');
        });

        // Festivals (CRUD managed under staff, scoped in controller)
        Route::get('/festivals', [FestivalController::class, 'index'])->name('admin.festivals.index');
        Route::post('/festivals', [FestivalController::class, 'store'])->name('admin.festivals.store');
        Route::get('/festivals/{id}/edit', [FestivalController::class, 'edit'])->name('admin.festivals.edit');
        Route::put('/festivals/{id}', [FestivalController::class, 'update'])->name('admin.festivals.update');
        Route::delete('/festivals/{id}', [FestivalController::class, 'destroy'])->name('admin.festivals.destroy');

        // Bookings (Manage queue status)
        Route::get('/bookings', [DarshanController::class, 'index'])->name('admin.bookings.index');
        Route::post('/bookings/{id}/status', [DarshanController::class, 'updateStatus'])->name('admin.bookings.status');

        // Donations & Receipts
        Route::get('/donations', [DonationController::class, 'index'])->name('admin.donations.index');
        Route::get('/donations/{id}', [DonationController::class, 'show'])->name('admin.donations.show');

        // Registered Devotees
        Route::get('/devotees', [AdminDashboardController::class, 'devotees'])->name('admin.devotees.index');

        // Reports
        Route::get('/reports', [AdminDashboardController::class, 'reports'])->name('admin.reports.index');

        // Search
        Route::get('/search', [AdminDashboardController::class, 'search'])->name('admin.search.index');

        // Pages (Admin-only)
        Route::middleware(['admin'])->group(function () {
            Route::get('/pages', [PagesController::class, 'editIndex'])->name('admin.pages.index');
            Route::get('/pages/{key}/edit', [PagesController::class, 'edit'])->name('admin.pages.edit');
            Route::put('/pages/{key}', [PagesController::class, 'update'])->name('admin.pages.update');
        });
    });
});

