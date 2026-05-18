<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FinancierController;


Route::middleware('auth')->group(function () {
    Route::get('/financier/dashboard', [FinancierController::class, 'dashboard'])->name('financier.dashboard');
    Route::get('/financier/management', [FinancierController::class, 'index'])->name('financier.index');
    Route::get('/financier/create', [FinancierController::class, 'create'])->name('financier.create');
    Route::post('/financier/store', [FinancierController::class, 'store'])->name('financier.store');
    Route::get('/financier/edit/{financierUid}', [FinancierController::class, 'edit'])->name('financier.edit');
    Route::put('/financier/update/{financierUid}', [FinancierController::class, 'update'])->name('financier.update');
    Route::delete('/financier/delete/{financierUid}', [FinancierController::class, 'destroy'])->name('financier.destroy');
});