<?php

use App\Http\Controllers\BrokerController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/broker/management', [BrokerController::class, 'index'])->name('broker.index');
    Route::get('/broker/create', [BrokerController::class, 'create'])->name('broker.create');
    Route::post('/broker/store', [BrokerController::class, 'store'])->name('broker.store');
    Route::get('/broker/edit/{brokerUid}', [BrokerController::class, 'edit'])->name('broker.edit');
    Route::put('/broker/update/{brokerUid}', [BrokerController::class, 'update'])->name('broker.update');
    Route::delete('/broker/delete/{brokerUid}', [BrokerController::class, 'destroy'])->name('broker.destroy');
    Route::get('/broker/show/{brokerUid}', [BrokerController::class, 'show'])->name('broker.show');
    Route::get('/broker-by-user', [BrokerController::class, 'brokerByUser'])->name('broker.broker-by-user');
    Route::get('/broker-by-user/{brokerUid}', [BrokerController::class, 'brokerByUserList'])->name('broker.broker-by-user.list');
    Route::post('/broker/{brokerUid}/request-edit', [BrokerController::class, 'requestEdit'])->name('broker.requestEdit');
    Route::post('/broker/{brokerUid}/approve-edit', [BrokerController::class, 'approveEdit'])->name('broker.approveEdit');
    Route::post('/broker/{brokerUid}/reject-edit', [BrokerController::class, 'rejectEdit'])->name('broker.rejectEdit');
    // Broker work routes
    Route::get('/broker/{brokerUid}/work', [BrokerController::class, 'showAddWorkForm'])->name('broker.work.form');
    Route::post('/broker/{brokerUid}/work', [BrokerController::class, 'storeWork'])->name('broker.work.store');
    Route::get('/broker-works', [BrokerController::class, 'worksIndex'])->name('broker.works.index');

    // Broker Commission Routes
    Route::get('/broker/commissions/all', [\App\Http\Controllers\BrokerCommissionController::class, 'all'])->name('broker.commission.all');
    Route::get('/broker/{brokerUid}/commissions', [\App\Http\Controllers\BrokerCommissionController::class, 'index'])->name('broker.commission.index');
    Route::post('/broker/{brokerUid}/commissions', [\App\Http\Controllers\BrokerCommissionController::class, 'store'])->name('broker.commission.store');
    Route::get('/broker/commissions/pending', [\App\Http\Controllers\BrokerCommissionController::class, 'pending'])->name('broker.commission.pending');
    Route::post('/broker/commissions/{id}/approve', [\App\Http\Controllers\BrokerCommissionController::class, 'approve'])->name('broker.commission.approve');
    Route::post('/broker/commissions/{id}/reject', [\App\Http\Controllers\BrokerCommissionController::class, 'reject'])->name('broker.commission.reject');

    // Add this to your web.php routes file
    Route::post('/broker-status-check', [BrokerController::class, 'checkBrokerStatusApi'])->name('broker.status.check');
}); 