<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [FrontController::class, 'index'])->name('front.index');
Route::get('/search', [FrontController::class, 'search'])->name('front.search');
Route::get('/category/{category:slug}', [FrontController::class, 'category'])->name('front.category');
Route::get('/details/{house:slug}', [FrontController::class, 'details'])->name('front.details');
Route::get('/pricing',[FrontController::class,'pricing'])->name('front.pricing');
Route::get('/simulasi', [FrontController::class,'simulasi'])->name('front.simulation');
Route::get('/property', function () {
    return view('front.property');
})->name('front.property');


Route::match(['get', 'post'], '/mortgage/interest/payment/midtrans/notification', 
    [DashboardController::class, 'paymentMidtransNotification'])
    ->name('front.payment_midtrans_notification');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Customer Specific Routes
    Route::middleware('role:customer')->group(function () {
        Route::post('/dashboard/mortgage/installment/payment', [DashboardController::class, 'paymentStoreMidtrans'])
            ->name('dashboard.installment.payment_store_midtrans');

        Route::get('/request/mortgage/{interest}', [FrontController::class, 'interest'])
            ->name('front.interest');

        Route::post('/request/mortgage/submitted', [FrontController::class, 'request_interest'])
            ->name('front.interest.submitted');

        Route::get('/request/success', [FrontController::class, 'request_success'])
            ->name('front.request_success');

        Route::get('/dashboard/mortgages', [DashboardController::class, 'index'])
            ->name('dashboard.mortgages.index');

        Route::get('/dashboard/mortgage/{mortgageRequest}', [DashboardController::class, 'details'])
            ->name('dashboard.mortgage.details');

        Route::get('/dashboard/mortgage/installment/{installment}', [DashboardController::class, 'installment_details'])
            ->name('dashboard.installment.details');
    });
});

require __DIR__ . '/auth.php';