<?php

use App\Http\Controllers\Admin\BarSaleController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReservationRequestController;
use App\Http\Controllers\SuperAdmin\ReportController;
use App\Http\Controllers\SuperAdmin\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::post('/reservation-request', [ReservationRequestController::class, 'store'])
    ->name('reservation.request.store');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:admin,super_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', DashboardController::class)
            ->name('dashboard');

        Route::get('/reservations', [AdminReservationController::class, 'index'])
            ->name('reservations.index');

        Route::post('/reservations', [AdminReservationController::class, 'store'])
            ->name('reservations.store');

        Route::patch('/reservations/{reservation}/approve', [AdminReservationController::class, 'approve'])
            ->name('reservations.approve');

        Route::patch('/reservations/{reservation}/complete', [AdminReservationController::class, 'complete'])
            ->name('reservations.complete');

        Route::patch('/reservations/{reservation}/cancel', [AdminReservationController::class, 'cancel'])
            ->name('reservations.cancel');

        Route::resource('products', ProductController::class)
            ->except(['show']);

        Route::get('/bar', [BarSaleController::class, 'index'])
            ->name('bar.index');

        Route::post('/bar/sales', [BarSaleController::class, 'store'])
            ->name('bar.sales.store');
    });

Route::middleware(['auth', 'role:super_admin'])
    ->prefix('super')
    ->name('super.')
    ->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');

        Route::resource('users', UserController::class)
            ->except(['show']);
    });
