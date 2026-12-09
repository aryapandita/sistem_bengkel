<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MechanicController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServiceOrderController;
use App\Http\Controllers\SparePartController;
use App\Http\Controllers\StrukController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Order Servis (Admin, Kasir, Mekanik, Pelanggan - dibatasi lebih lanjut oleh ServiceOrderPolicy)
    Route::get('/orders', [ServiceOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [ServiceOrderController::class, 'create'])
        ->middleware('role:admin,kasir')
        ->name('orders.create');
    Route::post('/orders', [ServiceOrderController::class, 'store'])
        ->middleware('role:admin,kasir')
        ->name('orders.store');
    Route::get('/orders/{order}', [ServiceOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [ServiceOrderController::class, 'updateStatus'])
        ->middleware('role:admin,kasir,mekanik')
        ->name('orders.status');
    Route::post('/orders/{order}/items', [ServiceOrderController::class, 'addItem'])
        ->middleware('role:admin,kasir,mekanik')
        ->name('orders.items.store');
    Route::delete('/orders/{order}/items/{item}', [ServiceOrderController::class, 'removeItem'])
        ->middleware('role:admin,kasir,mekanik')
        ->name('orders.items.destroy');
    Route::patch('/orders/{order}/cancel', [ServiceOrderController::class, 'cancel'])
        ->middleware('role:admin,kasir')
        ->name('orders.cancel');

    // Pelanggan & Kendaraan (Admin & Kasir)
    Route::middleware('role:admin,kasir')->group(function () {
        Route::resource('customers', CustomerController::class)->except(['show']);
        Route::resource('vehicles', VehicleController::class);

        // Pembayaran, Nota PDF, dan Cetak Struk 80mm
        Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::post('/orders/{order}/pay', [PaymentController::class, 'process'])->name('payments.process');
        Route::get('/orders/{order}/nota', [PaymentController::class, 'nota'])->name('orders.nota');
        Route::get('/orders/{order}/struk', [StrukController::class, 'show'])->name('struk.show');
    });

    // Data Master & Laporan (Admin Only)
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::resource('mechanics', MechanicController::class)->except(['show']);
        Route::resource('services', ServiceController::class)->except(['show']);
        Route::resource('spare-parts', SparePartController::class)->except(['show']);

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
    });
});

require __DIR__ . '/auth.php';
