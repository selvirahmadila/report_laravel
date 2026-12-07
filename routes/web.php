<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\AdminAccountController;
use App\Http\Controllers\AdminAccountManagementController;
use App\Http\Controllers\AdminPegawaiController;
use App\Http\Controllers\HandlerReportController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\AdminInventoryController;
use App\Http\Controllers\UserBarangController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});


/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:login')
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
|
| Port User:
| http://127.0.0.1:8000
|
*/

Route::middleware([
    'auth:user',
    'role:user',
    'app.port:' . config('app.role_ports.user')
])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [UserDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/barang', [UserBarangController::class, 'index'])
            ->name('inventory.index');


        /*
        |--------------------------------------------------------------------------
        | LAPORAN
        |--------------------------------------------------------------------------
        */

        // Daftar laporan
        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');

        // Form buat laporan
        Route::get('/reports/create', [ReportController::class, 'create'])
            ->name('reports.create');

        // Simpan laporan baru
        Route::post('/reports', [ReportController::class, 'store'])
            ->name('reports.store');

        // Form edit laporan
        Route::get('/reports/{id}/edit', [ReportController::class, 'edit'])
            ->name('reports.edit');

        // Update laporan
        Route::put('/reports/{id}', [ReportController::class, 'update'])
            ->name('reports.update');

        Route::patch('/reports/{id}/cancel', [ReportController::class, 'cancel'])
            ->name('reports.cancel');

        // Detail laporan
        Route::get('/reports/{id}', [ReportController::class, 'show'])
            ->name('reports.show');

        Route::get('/penanganan', [HandlerReportController::class, 'index'])->name('handling.index');
        Route::get('/riwayat-penanganan', [HandlerReportController::class, 'history'])->name('handling.history');
        Route::get('/penanganan/{id}', [HandlerReportController::class, 'show'])->name('handling.show');
        Route::post('/penanganan/{id}/claim', [HandlerReportController::class, 'claim'])->name('handling.claim');
        Route::put('/penanganan/{id}', [HandlerReportController::class, 'update'])->name('handling.update');


        /*
        |--------------------------------------------------------------------------
        | PROFIL
        |--------------------------------------------------------------------------
        */

        Route::get('/profile', [ProfileController::class, 'show'])
            ->name('profile');

        Route::put('/profile/placement', [ProfileController::class, 'updatePlacement'])
            ->name('profile.placement');

        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
            ->name('profile.update');

    });


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
|
| Port Admin:
| http://127.0.0.1:8001
|
*/

Route::middleware([
    'auth:admin',
    'role:admin',
    'app.port:' . config('app.role_ports.admin')
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | LAPORAN
        |--------------------------------------------------------------------------
        */

        // Daftar laporan
        Route::get('/reports', [AdminReportController::class, 'index'])
            ->name('reports.index');

        // Detail laporan
        Route::get('/reports/{id}', [AdminReportController::class, 'show'])
            ->name('reports.show');

        Route::get('/inventory/maintenance', [AdminInventoryController::class, 'maintenanceIndex'])
            ->name('inventory.maintenance');
        Route::get('/inventory/categories', [AdminInventoryController::class, 'categories'])
            ->name('inventory.categories');
        Route::post('/inventory/categories', [AdminInventoryController::class, 'storeCategory'])
            ->name('inventory.categories.store');
        Route::put('/inventory/categories/{id}', [AdminInventoryController::class, 'updateCategory'])
            ->name('inventory.categories.update');
        Route::delete('/inventory/categories/{id}', [AdminInventoryController::class, 'deleteCategory'])
            ->name('inventory.categories.delete');
        Route::post('/inventory/subcategories', [AdminInventoryController::class, 'storeSubcategory'])
            ->name('inventory.subcategories.store');
        Route::put('/inventory/subcategories/{id}', [AdminInventoryController::class, 'updateSubcategory'])
            ->name('inventory.subcategories.update');
        Route::delete('/inventory/subcategories/{id}', [AdminInventoryController::class, 'deleteSubcategory'])
            ->name('inventory.subcategories.delete');
        Route::get('/inventory', [AdminInventoryController::class, 'index'])
            ->name('inventory.index');
        Route::get('/inventory/create', [AdminInventoryController::class, 'create'])
            ->name('inventory.create');
        Route::post('/inventory', [AdminInventoryController::class, 'store'])
            ->name('inventory.store');
        Route::get('/inventory/{id}/edit', [AdminInventoryController::class, 'edit'])
            ->name('inventory.edit');
        Route::put('/inventory/{id}', [AdminInventoryController::class, 'update'])
            ->name('inventory.update');
        Route::get('/inventory/{id}', [AdminInventoryController::class, 'show'])
            ->name('inventory.show');


        /*
        |--------------------------------------------------------------------------
        | PENGGUNA
        |--------------------------------------------------------------------------
        */

        Route::get('/users', [AdminAccountManagementController::class, 'kelola'])
            ->name('users.index');
        Route::get('/users/create', [AdminAccountController::class, 'create'])
            ->name('users.create');
        Route::post('/users', [AdminAccountController::class, 'store'])
            ->name('users.store');
        Route::get('/users/{id}/password', [AdminAccountController::class, 'resetPasswordForm'])
            ->name('users.password.edit');
        Route::put('/users/{id}/password', [AdminAccountController::class, 'resetPassword'])
            ->name('users.password.update');
        Route::get('/users/{id}/access', [AdminAccountController::class, 'editAccess'])
            ->name('users.access.edit');
        Route::put('/users/{id}/access', [AdminAccountController::class, 'updateAccess'])
            ->name('users.access.update');
        Route::get('/pegawai', [AdminPegawaiController::class, 'index'])
            ->name('pegawai.index');


        /*
        |--------------------------------------------------------------------------
        | STATISTIK
        |--------------------------------------------------------------------------
        */

        Route::get('/statistics', function () {
            return 'Statistik';
        })->name('statistics');


        /*
        |--------------------------------------------------------------------------
        | PROFIL
        |--------------------------------------------------------------------------
        */

        Route::get('/profile', [ProfileController::class, 'show'])
            ->name('profile');
        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
            ->name('profile.update');

    });


