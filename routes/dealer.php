<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DealerController;

Route::middleware(['auth'])->group(function () {
    Route::get('/dealer/management', [DealerController::class, 'index'])->name('dealer.index');
    Route::get('/dealer/create', [DealerController::class, 'create'])->name('dealer.create');
    Route::post('/dealer/store', [DealerController::class, 'store'])->name('dealer.store');
    Route::get('/dealer/edit/{uid}', [DealerController::class, 'edit'])->name('dealer.edit');
    Route::put('/dealer/update/{uid}', [DealerController::class, 'update'])->name('dealer.update');
    Route::delete('/dealer/delete/{uid}', [DealerController::class, 'destroy'])->name('dealer.destroy');
});
