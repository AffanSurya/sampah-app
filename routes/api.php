<?php

use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryWasteController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\WasteOrderController;
use App\Http\Controllers\Api\WasteOrderHistoryController;
use App\Http\Controllers\Api\WastePickupController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::put('/user/update', [AuthController::class, 'update'])->middleware('auth:sanctum');



// Core waste order management routes
Route::get('/wasteOrder/show/pending', [WasteOrderController::class, 'showPendingStatus']);
Route::get('/wasteOrder/show/in-progress/{petugasId}', [WasteOrderController::class, 'showInProgressByPetugas']);
Route::post('/wasteOrder/create', [WasteOrderController::class, 'createWasteOrder']);
Route::put('/wasteOrder/{id}/accept', [WasteOrderController::class, 'acceptOrder']);
Route::put('/wasteOrder/{id}/cancel', [WasteOrderController::class, 'cancelOrder']);
Route::get('/wasteOrder/{id}', [WasteOrderController::class, 'show']);

// History routes - moved to WasteOrderHistoryController
Route::get('/wasteOrder/history/nasabah/{userId}', [WasteOrderHistoryController::class, 'getNasabahHistory']);
Route::get('/wasteOrder/history/petugas/{userId}', [WasteOrderHistoryController::class, 'getPetugasHistory']);


// Pickup process routes - moved to WastePickupController
Route::put('/wasteOrder/{id}/fill-details', [WastePickupController::class, 'fillWasteDetails']);
Route::put('/wasteOrder/{id}/complete', [WastePickupController::class, 'completePickup']);


Route::get('/customerStats/{userId}', [HomeController::class, 'customerStats']);
Route::get('/officerStats/{userId}', [HomeController::class, 'officerStats']);


Route::post('/address/store', [AddressController::class, "store"]);
Route::put('/address/{id}', [AddressController::class, 'update']);
Route::delete('/address/{id}', [AddressController::class, 'destroy']);
Route::get('/address/user/{userId}', [AddressController::class, 'show']);

Route::get('/categoryWaste', [CategoryWasteController::class, 'index']);
