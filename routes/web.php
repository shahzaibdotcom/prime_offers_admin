<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OfferController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\ConfigController;

// Mobile/Api landing
Route::get('/', function () {
    return view('welcome');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Guest
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    // Authenticated
    Route::middleware('auth:admin')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');

        // Content Management
        Route::middleware('permission:manage-offers')->resource('offers', OfferController::class);
        Route::middleware('permission:manage-companies')->resource('companies', CompanyController::class);
        Route::middleware('permission:manage-categories')->resource('categories', CategoryController::class);
        Route::middleware('permission:manage-cards')->resource('cards', CardController::class);
        Route::middleware('permission:manage-banks')->resource('banks', \App\Http\Controllers\Admin\BankController::class);
        Route::middleware('permission:manage-companies')->resource('branches', \App\Http\Controllers\Admin\BranchController::class);
        Route::get('companies/{company}/branches-list', [\App\Http\Controllers\Admin\CompanyController::class, 'getBranches'])->name('companies.branches-list');
        Route::middleware('permission:manage-home-sections')->group(function () {
            Route::resource('home-sections', \App\Http\Controllers\Admin\HomeSectionController::class);
            Route::post('home-sections/{homeSection}/tiles', [\App\Http\Controllers\Admin\HomeSectionController::class, 'addTile'])->name('home-sections.tiles.add');
            Route::delete('home-tiles/{tile}', [\App\Http\Controllers\Admin\HomeSectionController::class, 'deleteTile'])->name('home-tiles.destroy');
        });

        // Settings / Admin management
        Route::middleware('permission:manage-users')->resource('users', UserController::class);
        Route::middleware('permission:manage-admins')->resource('admins', AdminUserController::class);
        Route::middleware('permission:manage-roles')->resource('roles', RoleController::class);
        Route::middleware('permission:manage-permissions')->resource('permissions', PermissionController::class);
        Route::middleware('permission:manage-locations')->resource('locations', \App\Http\Controllers\Admin\LocationController::class);

        Route::middleware('permission:manage-config')->group(function () {
            Route::get('/config', [ConfigController::class, 'index'])->name('config.index');
            Route::post('/config', [ConfigController::class, 'update'])->name('config.update');
        });
    });
});
