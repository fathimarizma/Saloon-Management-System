<?php

use Illuminate\Support\Facades\Route;
use Modules\ServicesManagement\app\Http\Controllers\ServicesManagementController;

// use Modules\ServicesManagement\app\Http\Controllers\ServicesManagementController;

Route::get('/services', [ServicesManagementController::class, 'index']);
Route::post('/services', [ServicesManagementController::class, 'store']);
Route::get('/services/{id}', [ServicesManagementController::class, 'show']);
Route::put('/services/{id}', [ServicesManagementController::class, 'update']);
Route::delete('/services/{id}', [ServicesManagementController::class, 'destroy']);
