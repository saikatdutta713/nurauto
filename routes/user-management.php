<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/user/management', [UserController::class, 'index'])->name('user.index');
    Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
    Route::post('/user/store', [UserController::class, 'store'])->name('user.store');
    Route::get('/user/edit/{userUid}', [UserController::class, 'edit'])->name('user.edit');
    Route::get('/user/profile/edit/{userUid}', [UserController::class, 'profileEdit'])->name('user.profile.edit');
    Route::put('/user/update/{userUid}', [UserController::class, 'update'])->name('user.update');
    Route::put('/user/profile/update/{userUid}', [UserController::class, 'profileUpdate'])->name('user.profile.update');
    Route::delete('/user/delete/{userUid}', [UserController::class, 'destroy'])->name('user.destroy');
    Route::get('/user/show/{userUid}', [UserController::class, 'show'])->name('user.show');
    Route::get('/account', function () {
        return view('user.account');
    })->name('user.account');
    Route::get('/lead-conversions', [UserController::class, 'leadConversions'])->name('lead.conversions');
    Route::get('/user/backoffice', [UserController::class, 'indexByRole'])->defaults('roleName', 'backoffice')->name('user.backoffice');
    Route::get('/user/accountant', [UserController::class, 'indexByRole'])->defaults('roleName', 'accountant')->name('user.accountant');
    Route::get('/user/insurance-agent', [UserController::class, 'indexByRole'])->defaults('roleName', 'insurance-agent')->name('user.insurance-agent');
    Route::get('/user/rto-agent', [UserController::class, 'indexByRole'])->defaults('roleName', 'rto-agent')->name('user.rto-agent');
    
    Route::get('/user/customers', [UserController::class,'allCustomers'])->name('user.user-by-customers');
    Route::get('/user/non-customers', [UserController::class,'nonCustomers'])->name('user.non-customers');
    Route::get('/user/account-view/{userUid}', [UserController::class,'accountView'])->name('user.account.view');
    Route::get('/user/credit-history/{userUid}', [UserController::class, 'creditHistory'])->name('user.credit.history');
    Route::post('/user/update-limit', [UserController::class, 'updateLimit'])->name('user.update.limit');
});