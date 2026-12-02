<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\BookingController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('api')->get('/ping', function () {
    return response()->json(['message' => 'pong']);
});

Route::prefix('v1/{salon_slug}')->middleware(['check.salon.slug'])->group(function () {
    // Services API
    Route::get('/services', [App\Http\Controllers\Api\ServiceController::class, 'index']);
});

// Admin API routes (enforce staff/custom role access and granular booking permissions)
Route::group(['prefix' => 'admin/api', 'middleware' => ['auth', 'api', 'staff.access']], function () {
    // Booking routes
    Route::get('/bookings', [BookingController::class, 'getBookings'])->middleware('permission:bookings.view');
    Route::get('/bookings/{id}', [BookingController::class, 'show'])->middleware('permission:bookings.view');
    Route::post('/bookings', [BookingController::class, 'store'])->middleware('permission:bookings.create');
    Route::put('/bookings/{id}', [BookingController::class, 'update'])->middleware('permission:bookings.edit');
    Route::delete('/bookings/{id}', [BookingController::class, 'destroy'])->middleware('permission:bookings.delete');

    // Staff, Customer, Service lookups for authorized booking operators
    Route::get('/staff', [BookingController::class, 'getStaff'])->middleware('permission:bookings.view|bookings.create|bookings.edit');
    Route::get('/customers', [BookingController::class, 'getCustomers'])->middleware('permission:bookings.view|bookings.create|bookings.edit');
    Route::get('/services', [BookingController::class, 'getServices'])->middleware('permission:bookings.view|bookings.create|bookings.edit');
}); 