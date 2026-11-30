<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Booth\QrBoothController;

// Redirect root ke dashboard
Route::get('/', fn() => redirect()->route('admin.dashboard'));

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Members
    Route::prefix('members')->name('members.')->group(function () {
        Route::get('/',           [MemberController::class, 'index'])->name('index');
        Route::get('/create',     [MemberController::class, 'create'])->name('create');
        Route::post('/',          [MemberController::class, 'store'])->name('store');
        Route::get('/{member}',   [MemberController::class, 'show'])->name('show');
        Route::get('/{member}/edit', [MemberController::class, 'edit'])->name('edit');
        Route::put('/{member}',   [MemberController::class, 'update'])->name('update');
        Route::delete('/{member}', [MemberController::class, 'destroy'])->name('destroy');
    });


    // Packages
    Route::prefix('packages')->name('packages.')->group(function () {
        Route::get('/',              [PackageController::class, 'index'])->name('index');
        Route::get('/create',        [PackageController::class, 'create'])->name('create');
        Route::post('/',             [PackageController::class, 'store'])->name('store');
        Route::get('/{package}/edit', [PackageController::class, 'edit'])->name('edit');
        Route::put('/{package}',     [PackageController::class, 'update'])->name('update');
        Route::delete('/{package}',  [PackageController::class, 'destroy'])->name('destroy');
        Route::patch('/{package}/toggle', [PackageController::class, 'toggle'])->name('toggle');
    });

    // Payments (placeholder — diisi step 6)
    // routes/web.php — ganti placeholder payments

    Route::prefix('payments')->name('payments.')->group(function () {
        Route::get('/',                        [PaymentController::class, 'index'])->name('index');
        Route::get('/create',                  [PaymentController::class, 'create'])->name('create');
        Route::post('/',                       [PaymentController::class, 'store'])->name('store');
        Route::get('/{payment}',               [PaymentController::class, 'show'])->name('show');
        Route::get('/{payment}/add-payment',   [PaymentController::class, 'addPaymentForm'])->name('add-payment.form');
        Route::post('/{payment}/add-payment',  [PaymentController::class, 'addPaymentStore'])->name('add-payment.store');
        Route::post('/{payment}/carry-quota',  [PaymentController::class, 'carryQuota'])->name('carry-quota');
    });

    // Attendances (placeholder — diisi step 7)
    // routes/web.php — ganti placeholder attendances

    Route::prefix('attendances')->name('attendances.')->group(function () {
        Route::get('/',             [AttendanceController::class, 'index'])->name('index');
        Route::get('/create',       [AttendanceController::class, 'create'])->name('create');
        Route::post('/',            [AttendanceController::class, 'store'])->name('store');
        Route::get('/{attendance}', [AttendanceController::class, 'show'])->name('show');
        Route::delete('/{attendance}', [AttendanceController::class, 'destroy'])->name('destroy');
    });
});


// routes/web.php — ganti placeholder booth + tambah QR route di admin

// Tambah di dalam group admin.members
Route::get('/{member}/qr', [MemberController::class, 'showQr'])->name('qr');

// Booth routes
Route::prefix('booth')->name('booth.')->group(function () {
    Route::get('/',        [QrBoothController::class, 'index'])->name('index');
    Route::post('/checkin', [QrBoothController::class, 'checkIn'])->name('checkin');
    Route::get('/status',  [QrBoothController::class, 'status'])->name('status');
});
