<?php

use App\Http\Controllers\FollowupController;
use App\Http\Controllers\LeadController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/lead/management', [LeadController::class, 'index'])->name('lead.index');
    Route::get('/lead/create', [LeadController::class, 'create'])->name('lead.create');
    Route::post('/lead/store', [LeadController::class, 'store'])->name('lead.store');
    Route::get('/lead/edit/{leadUid}', [LeadController::class, 'edit'])->name('lead.edit');
    Route::put('/lead/update/{leadUid}', [LeadController::class, 'update'])->name('lead.update');
    Route::delete('/lead/delete/{leadUid}', [LeadController::class, 'destroy'])->name('lead.destroy');
    Route::get('/lead/show/{leadUid}', [LeadController::class, 'show'])->name('lead.show');
    Route::get('/lead-by-user', [LeadController::class, 'leadByUser'])->name('lead.lead-by-user');
    Route::get('/lead-by-user/{leadUid}', [LeadController::class, 'leadByUserList'])->name('lead.lead-by-user.list');
    Route::get('/lead-by-status', [LeadController::class, 'leadByStatus'])->name('lead.lead-by-status');
    Route::get('/lead-by-status/{status}', [LeadController::class, 'leadsByStatus'])->name('lead.lead-by-status.details');
    Route::get('/lead-transfer-list', [LeadController::class, 'leadTransferList'])->name('lead.lead-transfer-list');
    Route::post('/lead-transfer', [LeadController::class, 'leadTransfer'])->name('lead.lead-transfer');

    Route::post('/lead/{leadUid}/request-edit', [LeadController::class, 'requestEdit'])->name('lead.requestEdit');
    Route::post('/lead/{leadUid}/approve-edit', [LeadController::class, 'approveEdit'])->name('lead.approveEdit');
    Route::post('/lead/{leadUid}/reject-edit', [LeadController::class, 'rejectEdit'])->name('lead.rejectEdit');

    Route::get('/lead/add/customer', [LeadController::class, 'addCustomerForm'])->name('lead.addCustomerForm');
    Route::post('/lead/add/customer', [LeadController::class, 'addCustomer'])->name('lead.addCustomer');

    Route::get('/lead/today/new/leads', [LeadController::class, 'todayNewLeads'])->name('lead.today-new-leads');
    Route::get('/lead/today/followups', [LeadController::class, 'todayFollowups'])->name('lead.today-followups');
    Route::get('/lead/today/overdues', [LeadController::class, 'todayOverdues'])->name('lead.today-overdues');
    
    // Backoffice / Lead Controller extensions
    Route::get('/converted-customers', [LeadController::class, 'convertedCustomers'])->name('lead.converted-customers');
    Route::post('/initiate-dealer-payment', [LeadController::class, 'initiateDealerPayment'])->name('lead.initiate-dealer-payment');
    Route::post('/assign-insurance-agent', [LeadController::class, 'assignInsuranceAgent'])->name('lead.assign-insurance-agent');
    Route::post('/assign-rto-agent', [LeadController::class, 'assignRtoAgent'])->name('lead.assign-rto-agent');
    Route::post('/initiate-registration', [LeadController::class, 'initiateRegistration'])->name('lead.initiate-registration');
    Route::post('/initiate-registration-payment', [LeadController::class, 'initiateRegistrationPayment'])->name('lead.initiate-registration-payment');

    // Followup routes (nested under lead)
    Route::prefix('/lead/{leadUid}/followups')->name('lead.followups.')->group(function () {
        Route::get('/', [FollowupController::class, 'index'])->name('index');
        Route::get('/create', [FollowupController::class, 'create'])->name('create');
        Route::post('/', [FollowupController::class, 'store'])->name('store');
        // Route::get('/{followupUid}/edit', [FollowupController::class, 'edit'])->name('.edit');
        // Route::put('/{followupUid}', [FollowupController::class, 'update'])->name('.update');
        // Route::delete('/{followupUid}', [FollowupController::class, 'destroy'])->name('.destroy');
        // Route::get('/{followupUid}', [FollowupController::class, 'show'])->name('.show');
    });
});