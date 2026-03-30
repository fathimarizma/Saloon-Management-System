<?php

use Illuminate\Support\Facades\Route;
use Modules\AppointmentManagement\app\Http\Controllers\AppointmentManagementController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('appointment-management', AppointmentManagementController::class);
});