<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

use App\Http\Controllers\ProfileController;

// Admin Global
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MaintenanceController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\InstalasiController;



/*
|--------------------------------------------------------------------------
| Home Route
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'index'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.process');
    
    Route::get('/register', [RegisterController::class, 'index'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.process');
    
    // Forgot Password
    Route::get('/forgot-password', [ForgotPasswordController::class, 'index'])
        ->name('password.request');
    
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])
        ->middleware('throttle:5,1')
        ->name('password.email');
    
    // Reset Password
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'index'])
        ->name('password.reset');
    
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])
        ->middleware('throttle:5,1')
        ->name('password.update');

});

// ROUTE PUBLIC - DAPAT DIAKSES SEMUA USER
// Halaman scan QR dari gambar galeri
Route::get('/scan-qr', function () {
    return view('inventory.qr-scanner');
})->name('inventory.qr.scanner');

// Hasil scan QR
Route::get('/scan-qr/{id}', [InventoryController::class, 'unitShow'])
    ->name('inventory.unit.scan');

/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| Role
|--------------------------------------------------------------------------
*/
/*
|--------------------------------------------------------------------------
| Profile Settings - All Authenticated Users
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile.index');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::put('/profile/email', [ProfileController::class, 'updateEmail'])
        ->name('profile.email.update');

    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password.update');

});


//Admin global
Route::middleware(['auth', 'role:admin_global'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/maintenance', [MaintenanceController::class, 'index'])
            ->name('maintenance.index');

        Route::get('/maintenance/create', [MaintenanceController::class, 'create'])
            ->name('maintenance.create');

        Route::post('/maintenance', [MaintenanceController::class, 'store'])
            ->name('maintenance.store');

        Route::get('/maintenance/{id}', [MaintenanceController::class, 'show'])
            ->name('maintenance.show');

        Route::get('/maintenance/{id}/edit', [MaintenanceController::class, 'edit'])
            ->name('maintenance.edit');

        Route::put('/maintenance/{id}', [MaintenanceController::class, 'update'])
            ->name('maintenance.update');

        Route::delete('/maintenance/{id}', [MaintenanceController::class, 'destroy'])
            ->name('maintenance.destroy');
        
        // Inventory
        Route::get('/inventory', [InventoryController::class, 'index'])
            ->name('inventory.index');

        Route::get('/inventory/{id}', [InventoryController::class, 'show'])
            ->name('inventory.show');
        
        Route::post('/inventory/{id}/generate-qrcodes', [
                InventoryController::class,
                'generateQrCodes'
            ])->name('inventory.generate-qrcodes');

        // Inventory - Edit Barang
        Route::get('/inventory/{id}/edit', [InventoryController::class, 'editBarang'])
            ->name('inventory.edit');

        Route::put('/inventory/{id}', [InventoryController::class, 'updateBarang'])
            ->name('inventory.update');

        // Inventory - Edit Unit Aset
         Route::get('/inventory/unit/{id}/edit', [InventoryController::class, 'editUnit'])
             ->name('inventory.unit.edit');
         
         Route::put('/inventory/unit/{id}', [InventoryController::class, 'updateUnit'])
             ->name('inventory.unit.update');

        // Inventory - Detail Unit Aset
        Route::get('/inventory/unit/{id}', [InventoryController::class, 'showUnit'])
            ->name('inventory.unit.show');

        Route::delete('/inventory/unit/{id}', [InventoryController::class, 'destroyUnit'])
            ->name('inventory.unit.destroy');

        // Management - Employee
        Route::get('/management/employee', [EmployeeController::class, 'index'])
            ->name('employee.index');

        Route::get('/management/employee/create', [EmployeeController::class, 'create'])
            ->name('employee.create');

        Route::post('/management/employee', [EmployeeController::class, 'store'])
            ->name('employee.store');

        Route::get('/management/employee/{id}', [EmployeeController::class, 'show'])
            ->name('employee.show');

        Route::get('/management/employee/{id}/edit', [EmployeeController::class, 'edit'])
            ->name('employee.edit');

        Route::put('/management/employee/{id}', [EmployeeController::class, 'update'])
            ->name('employee.update');

        Route::delete('/management/employee/{id}', [EmployeeController::class, 'destroy'])
            ->name('employee.destroy');

        // Management - User
        Route::get('/management/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::get('/management/users/create', [UserController::class, 'create'])
            ->name('users.create');

        Route::post('/management/users', [UserController::class, 'store'])
            ->name('users.store');

        Route::get('/management/users/{id}', [UserController::class, 'show'])
            ->name('users.show');

        Route::get('/management/users/{id}/edit', [UserController::class, 'edit'])
            ->name('users.edit');

        Route::put('/management/users/{id}', [UserController::class, 'update'])
            ->name('users.update');

        Route::delete('/management/users/{id}', [UserController::class, 'destroy'])
            ->name('users.destroy');

        // Department Management
        Route::get('/departments', [DepartmentController::class, 'index'])
            ->name('departments.index');

        Route::get('/departments/create', [DepartmentController::class, 'create'])
            ->name('departments.create');

        Route::post('/departments', [DepartmentController::class, 'store'])
            ->name('departments.store');

        Route::get('/departments/{id}', [DepartmentController::class, 'show'])
            ->name('departments.show');

        Route::get('/departments/{id}/edit', [DepartmentController::class, 'edit'])
            ->name('departments.edit');

        Route::put('/departments/{id}', [DepartmentController::class, 'update'])
            ->name('departments.update');

        Route::delete('/departments/{id}', [DepartmentController::class, 'destroy'])
            ->name('departments.destroy');

        // Installasi
        Route::get('/instalasi', [InstalasiController::class, 'index'])
            ->name('instalasi.index');

        Route::get('/instalasi/create', [InstalasiController::class, 'create'])
            ->name('instalasi.create');

        Route::post('/instalasi', [InstalasiController::class, 'store'])
            ->name('instalasi.store');

        Route::get('/instalasi/{id}', [InstalasiController::class, 'show'])
            ->name('instalasi.show');

        Route::get('/instalasi/{id}/edit', [InstalasiController::class, 'edit'])
            ->name('instalasi.edit');

        Route::put('/instalasi/{id}', [InstalasiController::class, 'update'])
            ->name('instalasi.update');

        Route::delete('/instalasi/{id}', [InstalasiController::class, 'destroy'])
            ->name('instalasi.destroy');


    });


// Admin Gudang
Route::middleware(['auth', 'role:admin_gudang'])
    ->prefix('gudang')
    ->name('gudang.')
    ->group(function () {
        Route::get('/dashboard', fn () => 'Dashboard Admin Gudang')
            ->name('dashboard');
    });

Route::middleware(['auth', 'role:purchasing'])
    ->prefix('purchasing')
    ->name('purchasing.')
    ->group(function () {
        Route::get('/dashboard', fn () => 'Dashboard Purchasing')
            ->name('dashboard');
    });

Route::middleware(['auth', 'role:finance'])
    ->prefix('finance')
    ->name('finance.')
    ->group(function () {
        Route::get('/dashboard', fn () => 'Dashboard Finance')
            ->name('dashboard');
    });

Route::middleware(['auth', 'role:it_support'])
    ->prefix('it-support')
    ->name('it-support.')
    ->group(function () {
        Route::get('/dashboard', fn () => 'Dashboard IT Support')
            ->name('dashboard');
    });

Route::middleware(['auth', 'role:karyawan'])
    ->prefix('karyawan')
    ->name('karyawan.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboard.index', [
                'role' => 'Karyawan',
            ]);
        })->name('dashboard');
    });