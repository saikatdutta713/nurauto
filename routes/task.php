<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/task/management', [TaskController::class, 'index'])->name('task.index');
    Route::get('/task/create', [TaskController::class, 'create'])->name('task.create');
    Route::post('/task/store', [TaskController::class, 'store'])->name('task.store');
    Route::get('/task/edit/{taskUid}', [TaskController::class, 'edit'])->name('task.edit');
    Route::put('/task/update/{taskUid}', [TaskController::class, 'update'])->name('task.update');
    Route::delete('/task/delete/{taskUid}', [TaskController::class, 'destroy'])->name('task.destroy');
    Route::get('/task/{taskUid}/finish', [TaskController::class, 'finish'])->name('task.finish');
    Route::put('/task/{taskUid}/finish', [TaskController::class, 'finishUpdate'])->name('task.finish.update');
});