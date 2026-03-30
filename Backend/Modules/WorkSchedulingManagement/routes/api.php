<?php

use Illuminate\Support\Facades\Route;
use Modules\WorkSchedulingManagement\app\Http\Controllers\WorkSchedulingManagementController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('workschedulingmanagements', WorkSchedulingManagementController::class)->names('workschedulingmanagement');
});
