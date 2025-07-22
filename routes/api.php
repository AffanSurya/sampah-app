<?php

use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\WasteOrderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


Route::get('/wasteOrder/show/pending', [WasteOrderController::class, 'showPendingStatus']);
Route::get('/wasteOrder/show/in-progress/{petugasId}', [WasteOrderController::class, 'showInProgressByPetugas']);
Route::post('/wasteOrder/create', [WasteOrderController::class, 'createWasteOrder']);
Route::get('/wasteOrder/history/nasabah/{userId}', [WasteOrderController::class, 'getnasabahHistory']);
Route::get('/wasteOrder/history/petugas/{userId}', [WasteOrderController::class, 'getPetugasHistory']);

Route::put('/wasteOrder/{id}/accept', [WasteOrderController::class, 'acceptOrder']);
Route::put('/wasteOrder/{id}/cancel', [WasteOrderController::class, 'cancelOrder']);
Route::put('/wasteOrder/{id}/fill-details', [WasteOrderController::class, 'fillWasteDetails']);
Route::put('/wasteOrder/{id}/complete', [WasteOrderController::class, 'completePickup']);


Route::get('/customerStats/{userId}', [HomeController::class, 'customerStats']);
Route::get('/officerStats/{userId}', [HomeController::class, 'officerStats']);


Route::post('/address/store', [AddressController::class, "store"]);
Route::put('/address/{id}', [AddressController::class, 'update']);
Route::delete('/address/{id}', [AddressController::class, 'destroy']);
Route::get('/address/user/{userId}', [AddressController::class, 'show']);
