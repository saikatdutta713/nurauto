<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/vehicles/search', [App\Http\Controllers\Api\VehicleApiController::class, 'search'])->name('api.vehicles.search');
Route::get('/vehicles/details/{chassis}', [App\Http\Controllers\Api\VehicleApiController::class, 'getByChassis'])->name('api.vehicles.details');
