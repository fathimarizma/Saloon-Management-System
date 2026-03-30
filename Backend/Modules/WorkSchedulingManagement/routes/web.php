<?php

use Illuminate\Support\Facades\Route;
use Modules\WorkSchedulingManagement\app\Http\Controllers\WorkSchedulingManagementController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('workschedulingmanagements', WorkSchedulingManagementController::class)->names('workschedulingmanagement');
});
