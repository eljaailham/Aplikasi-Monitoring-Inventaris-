<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\MessRoomController;
use App\Http\Controllers\MessOccupantController;
use App\Http\Controllers\AtkStockController;
use App\Http\Controllers\AtkTransactionController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\NotificationController;

Route::get('/', fn() => redirect()->route('login'));

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Kendaraan
    Route::resource('kendaraan', VehicleController::class);

    // Mess
    Route::resource('mess', MessRoomController::class);
    Route::get('/mess-occupants', [MessOccupantController::class, 'index'])->name('mess.occupants.index');
    Route::get('/mess-occupants/create', [MessOccupantController::class, 'create'])->name('mess.occupants.create');
    Route::post('/mess-occupants', [MessOccupantController::class, 'store'])->name('mess.occupants.store');
    Route::get('/mess-occupants/{occupant}/edit', [MessOccupantController::class, 'edit'])->name('mess.occupants.edit');
    Route::put('/mess-occupants/{occupant}', [MessOccupantController::class, 'update'])->name('mess.occupants.update');
    Route::post('/mess-occupants/{occupant}/checkout', [MessOccupantController::class, 'checkout'])->name('mess.occupants.checkout');
    Route::delete('/mess-occupants/{occupant}', [MessOccupantController::class, 'destroy'])->name('mess.occupants.destroy');

    // ATK
    Route::resource('atk', AtkStockController::class);
    Route::get('/atk-transactions', [AtkTransactionController::class, 'index'])->name('atk.transactions');
    Route::post('/atk-transactions', [AtkTransactionController::class, 'store'])->name('atk.transactions.store');

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/kendaraan', [LaporanController::class, 'kendaraan'])->name('laporan.kendaraan');
    Route::get('/laporan/kendaraan/pdf', [LaporanController::class, 'kendaraanPdf'])->name('laporan.kendaraan.pdf');
    Route::get('/laporan/mess', [LaporanController::class, 'mess'])->name('laporan.mess');
    Route::get('/laporan/mess/pdf', [LaporanController::class, 'messPdf'])->name('laporan.mess.pdf');
    Route::get('/laporan/atk', [LaporanController::class, 'atk'])->name('laporan.atk');
    Route::get('/laporan/atk/pdf', [LaporanController::class, 'atkPdf'])->name('laporan.atk.pdf');
    Route::get('/laporan/nilai-aset', [LaporanController::class, 'nilaiAset'])->name('laporan.nilai-aset');
    Route::get('/laporan/nilai-aset/pdf', [LaporanController::class, 'nilaiAsetPdf'])->name('laporan.nilai-aset.pdf');
    Route::get('/laporan/mutasi', [LaporanController::class, 'mutasi'])->name('laporan.mutasi');
    Route::get('/laporan/mutasi/pdf', [LaporanController::class, 'mutasiPdf'])->name('laporan.mutasi.pdf');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/get', [NotificationController::class, 'getNotifications'])->name('notifications.get');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::post('/notifications/clear-all', [NotificationController::class, 'clearAll'])->name('notifications.clear');

    // Settings
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    // Fallback for GET requests to the update route to prevent MethodNotAllowed exception
    Route::get('/settings/update-all', fn() => redirect()->route('settings.index'));
    Route::post('/settings/update-all', [SettingController::class, 'updateAll'])->name('settings.update_all');

    // Master Data (Admin Only)
    Route::middleware('admin')->prefix('master-data')->name('master-data.')->group(function () {
        Route::get('/', [MasterDataController::class, 'index'])->name('index');
        
        // Departments
        Route::post('/department', [MasterDataController::class, 'storeDepartment'])->name('department.store');
        Route::put('/department/{department}', [MasterDataController::class, 'updateDepartment'])->name('department.update');
        Route::delete('/department/{department}', [MasterDataController::class, 'destroyDepartment'])->name('department.destroy');

        // Vehicle Categories
        Route::post('/vehicle-category', [MasterDataController::class, 'storeVehicleCategory'])->name('vehicle-category.store');
        Route::put('/vehicle-category/{vehicleCategory}', [MasterDataController::class, 'updateVehicleCategory'])->name('vehicle-category.update');
        Route::delete('/vehicle-category/{vehicleCategory}', [MasterDataController::class, 'destroyVehicleCategory'])->name('vehicle-category.destroy');
        
        // Mess Categories
        Route::post('/mess-category', [MasterDataController::class, 'storeMessCategory'])->name('mess-category.store');
        Route::put('/mess-category/{messCategory}', [MasterDataController::class, 'updateMessCategory'])->name('mess-category.update');
        Route::delete('/mess-category/{messCategory}', [MasterDataController::class, 'destroyMessCategory'])->name('mess-category.destroy');
        
        // ATK Categories
        Route::post('/atk-category', [MasterDataController::class, 'storeAtkCategory'])->name('atk-category.store');
        Route::put('/atk-category/{atkCategory}', [MasterDataController::class, 'updateAtkCategory'])->name('atk-category.update');
        Route::delete('/atk-category/{atkCategory}', [MasterDataController::class, 'destroyAtkCategory'])->name('atk-category.destroy');
        
        // Suppliers
        Route::post('/supplier', [MasterDataController::class, 'storeSupplier'])->name('supplier.store');
        Route::put('/supplier/{supplier}', [MasterDataController::class, 'updateSupplier'])->name('supplier.update');
        Route::delete('/supplier/{supplier}', [MasterDataController::class, 'destroySupplier'])->name('supplier.destroy');
        
        // Users
        Route::post('/user', [MasterDataController::class, 'storeUser'])->name('user.store');
        Route::put('/user/{user}', [MasterDataController::class, 'updateUser'])->name('user.update');
        Route::delete('/user/{user}', [MasterDataController::class, 'destroyUser'])->name('user.destroy');
    });
});
