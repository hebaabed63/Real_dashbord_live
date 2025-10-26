<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MetricController;
use App\Http\Controllers\ServerController;

Route::post('/metrics', [MetricController::class, 'store']);
Route::get('/metrics', [MetricController::class, 'index']);
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/servers', [ServerController::class, 'index']);      // List all servers
Route::post('/servers', [ServerController::class, 'store']);     // Register new server
// Route::get('/servers/{server}', [ServerController::class, 'show']); // Get single server
// Route::put('/servers/{server}', [ServerController::class, 'update']); // Update server
// Route::delete('/servers/{server}', [ServerController::class, 'destroy']); // Delete server
