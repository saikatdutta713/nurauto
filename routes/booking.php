<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;

Route::middleware(['auth'])->group(function () {
    Route::get('/bookings', [BookingController::class, 'index'])->name('booking.index');
    Route::get('/bookings/create', [BookingController::class, 'create'])->name('booking.create.direct');
    Route::get('/leads/{uid}/book', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/bookings', [BookingController::class, 'store'])->name('booking.store');

    // Money Collection
    Route::get('/bookings/money-collection', [BookingController::class, 'moneyCollection'])->name('booking.money-collection');
    Route::post('/bookings/confirm-payment', [BookingController::class, 'confirmPayment'])->name('booking.confirm-payment');
});
