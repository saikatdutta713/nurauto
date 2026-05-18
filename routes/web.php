<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AvatarController;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeMail;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Mail\LeadConversionMail;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\VehicleStockController;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Controllers\LeadController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});


Route::get('/invoice/{id}', [InvoiceController::class, 'generate'])->name('invoice.generate');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
// For Modal AJAX
Route::get('/invoice/get/{id}', [InvoiceController::class, 'getData']);
Route::post('/invoice/update-ajax/{id}', [InvoiceController::class, 'updateAjax']);
Route::get('/invoice/{id}', [InvoiceController::class, 'generate']); // view invoice


// Old routes (keep)
Route::get('/invoice/edit/{id}', [InvoiceController::class, 'edit'])->name('invoice.edit');
Route::post('/invoice/update-old/{id}', [InvoiceController::class, 'update'])->name('invoice.update.old');


// Authenticated routes
Route::middleware(['auth'])->group(function () {
    Route::get('/service-requests', [ServiceRequestController::class, 'index'])->name('service.index');
Route::get('/download-invoice/{id}', [CustomerController::class, 'downloadInvoice'])->name('customer.downloadInvoice');
    Route::get('/service-requests/filter', [ServiceRequestController::class, 'filter'])->name('service.filter');
 Route::get('/service-requests/{id}/edit', [ServiceRequestController::class, 'edit'])->name('service.requests.edit');
    Route::put('/service-requests/{id}', [ServiceRequestController::class, 'update'])->name('service-requests.update');
    Route::get('/service/{id}/edit', [ServiceRequestController::class, 'edit'])->name('service.edit');
Route::get('/customer/dashboard', [CustomerController::class, 'index'])->name('customer.dashboard');
    // Service requests routes with role middleware
Route::post('/update-status', [App\Http\Controllers\ServiceRequestController::class, 'updateStatus'])
    ->name('service.updateStatus');
 Route::get('vehicle/sold', [VehicleController::class, 'soldIndex'])->name('vehicle.sold');
 Route::post('vehicle/mark-sold/{id}', [VehicleController::class, 'markSold'])->name('vehicle.mark-sold');
 Route::resource('vehicle', VehicleController::class);
 Route::resource('vehicle-stock', VehicleStockController::class);
 Route::post('vehicle-stock/brand', [VehicleStockController::class, 'storeBrand'])->name('vehicle-stock.store-brand');
 Route::post('vehicle-stock/model', [VehicleStockController::class, 'storeModel'])->name('vehicle-stock.store-model');
 Route::get('vehicle-stock/models-by-brand/{brand}', [VehicleStockController::class, 'getModelsByBrand'])->name('vehicle-stock.models-by-brand');
 Route::get('vehicle-stock/{id}/vehicles', [VehicleStockController::class, 'getStockVehicles']);
 Route::get('/service-requests', [App\Http\Controllers\ServiceRequestController::class, 'index'])
    ->name('service.requests');
Route::post('/service-requests/filter', [ServiceRequestController::class, 'filterByDate'])
     ->name('service.filterByDate');
    // Roles management
    Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
    Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
    Route::put('/roles/{id}', [RoleController::class, 'update'])->name('roles.update');
    Route::delete('/roles/{id}', [RoleController::class, 'destroy'])->name('roles.destroy');
    Route::get('/roles/{id}/check-users', [RoleController::class, 'checkUsers'])->name('roles.checkUsers');

    // Activity Logs
    Route::get('/activity-logs', [App\Http\Controllers\ActivityLogController::class, 'index'])->name('activity-logs.index');

    // Customer routes
    Route::get('/my-bookings', [CustomerController::class, 'myBookings'])->name('customer.bookings');
    Route::get('/customer/dashboard', [CustomerController::class, 'dashboard'])->name('customer.dashboard');
    Route::post('/my-bike', [CustomerController::class, 'storeBike'])->name('customer.storeBike');
    Route::get('/my-bike', [CustomerController::class, 'myBike'])->name('customer.mybike');
    Route::get('/service', [CustomerController::class, 'service'])->name('customer.service');
    Route::get('/customer/get-slots', [CustomerController::class, 'getSlots'])->name('customer.getSlots');
    Route::post('/service/store', [CustomerController::class, 'storeService'])->name('customer.storeService');
    Route::get('/menu4', [CustomerController::class, 'menu4'])->name('customer.menu4');
    Route::get('/menu5', [CustomerController::class, 'menu5'])->name('customer.menu5');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // Accountant Routes
    Route::middleware(['role:accountant|admin'])->group(function() {
        Route::get('/accountant/dealer-payments', [App\Http\Controllers\AccountantController::class, 'dealerPayments'])->name('accountant.dealer-payments');
        Route::post('/accountant/dealer-payment', [App\Http\Controllers\AccountantController::class, 'storeDealerPayment'])->name('accountant.store-dealer-payment');
        
        Route::get('/accountant/finance-disbursements', [App\Http\Controllers\AccountantController::class, 'financeDisbursements'])->name('accountant.finance-disbursements');
        Route::post('/accountant/confirm-disbursement', [App\Http\Controllers\AccountantController::class, 'confirmDisbursement'])->name('accountant.confirm-disbursement');
    });

    // Insurance Agent Routes
    Route::middleware(['role:insurance-agent|admin|backoffice'])->group(function() {
        Route::get('/insurance/dashboard', [App\Http\Controllers\InsuranceController::class, 'dashboard'])->name('insurance.dashboard');
        Route::get('/insurance/{id}', [App\Http\Controllers\InsuranceController::class, 'show'])->name('insurance.details');
        Route::post('/insurance/upload', [App\Http\Controllers\InsuranceController::class, 'uploadDocs'])->name('insurance.upload');
        Route::post('/insurance/upload-single', [App\Http\Controllers\InsuranceController::class, 'uploadSingleDoc'])->name('insurance.upload.single');
        Route::post('/insurance/update-status', [App\Http\Controllers\InsuranceController::class, 'updateStatus'])->name('insurance.update-status');

    });

    // RTO Agent Routes
    Route::middleware(['role:rto-agent|admin|backoffice'])->group(function() {
        Route::get('/rto/dashboard', [App\Http\Controllers\RtoController::class, 'dashboard'])->name('rto.dashboard');
        Route::get('/rto/{id}', [App\Http\Controllers\RtoController::class, 'show'])->name('rto.details');
        Route::post('/rto/upload', [App\Http\Controllers\RtoController::class, 'uploadDocs'])->name('rto.upload');
    });

    // Accountant Registration Payments
    Route::middleware(['role:accountant|admin'])->group(function() {
        Route::get('/accountant/registration-payments', [App\Http\Controllers\AccountantController::class, 'registrationPayments'])->name('accountant.registration-payments');
        Route::post('/accountant/registration-payment', [App\Http\Controllers\AccountantController::class, 'submitRegistrationPayment'])->name('accountant.submit-registration-payment');
    });

    // Admin Registration Payments
    Route::middleware(['role:admin'])->group(function() {
        Route::get('/admin/registration-payments', [LeadController::class, 'adminRegistrationPayments'])->name('lead.admin-registration-payments');
        Route::post('/admin/pay-registration-fee', [LeadController::class, 'payRegistrationFee'])->name('lead.pay-registration-fee');
        
        // New Combined Payment Approvals
        Route::get('/admin/payment-approvals', [App\Http\Controllers\AdminPaymentController::class, 'index'])->name('admin.payment.approvals');
        Route::post('/admin/payment/approve-registration', [App\Http\Controllers\AdminPaymentController::class, 'approveRegistration'])->name('admin.payment.approve-registration');
    });

});

// Test routes
Route::get('/test', function () {
    $user = User::first(); // pick the first user in DB
    Mail::to('saikatdutta.dev@gmail.com')->send(new WelcomeMail($user));
    return "Mail sent!";
});

Route::get('/test-mail', function () {
    $user = User::where('email', 'ranadutta712@gmail.com')->first();

    if ($user) {
        Mail::to($user->email)->send(new LeadConversionMail($user));
    } else {
        dd('User not found!');
    }
    
    Mail::to('saikatdutta.dev@gmail.com')->send(new LeadConversionMail($user));
    return 'Mail sent';
});

Route::get('/avatars/{filename}', function ($filename) {
    if (app()->environment('local')) {
        $path = public_path('/storage/avatars/' . $filename);
    } else {
        $path = public_path('/public/storage/avatars/' . $filename);
    }

    if (!File::exists($path)) {
        abort(404);
    }

    return response()->file($path, [
        'Content-Type' => File::mimeType($path),
    ]);
})->name('avatars.show');

// Additional route files
require __DIR__.'/auth.php';
require __DIR__ . '/user-management.php';
require __DIR__ . '/broker.php';
require __DIR__ . '/lead.php';
require __DIR__ . '/task.php';
require __DIR__ . '/financier.php';
require __DIR__ . '/dealer.php';
require __DIR__ . '/booking.php';
