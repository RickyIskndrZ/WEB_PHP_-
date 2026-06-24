<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontOfficeController;
use App\Http\Controllers\HousekeepingController;
use App\Http\Controllers\FnBController;
use App\Http\Controllers\OwnerController;

Route::get('/', function () {
    return redirect('/fo/dashboard');
});

// Front Office
Route::get('/fo/dashboard', [FrontOfficeController::class, 'dashboard']);
Route::get('/fo/reservations', [FrontOfficeController::class, 'reservations']);
Route::post('/fo/reservations', [FrontOfficeController::class, 'createReservation']);
Route::post('/fo/checkin/{id}', [FrontOfficeController::class, 'checkIn']);
Route::get('/fo/checkout/{id}/folio', [FrontOfficeController::class, 'getFolio']);
Route::post('/fo/invoice/{id}/charge', [FrontOfficeController::class, 'addCharge']);
Route::post('/fo/checkout/{id}', [FrontOfficeController::class, 'checkOut']);

// Housekeeping
Route::get('/hk/dashboard', [HousekeepingController::class, 'dashboard']);
Route::get('/hk/tasks', [HousekeepingController::class, 'tasks']);
Route::post('/hk/tasks/{id}/start', [HousekeepingController::class, 'startTask']);
Route::post('/hk/tasks/{id}/complete', [HousekeepingController::class, 'completeTask']);

// Owner
Route::get('/owner/dashboard', [OwnerController::class, 'dashboard']);
Route::get('/owner/approvals', [OwnerController::class, 'approvals']);
Route::post('/owner/approvals/request', [OwnerController::class, 'submitRequest']);
Route::post('/owner/approvals/{id}/approve', [OwnerController::class, 'approve']);
Route::post('/owner/approvals/{id}/reject', [OwnerController::class, 'reject']);

// F&B
Route::get('/fnb/dashboard', [FnBController::class, 'dashboard']);
Route::get('/fnb/pos', [FnBController::class, 'pos']);
Route::post('/fnb/orders', [FnBController::class, 'placeOrder']);
