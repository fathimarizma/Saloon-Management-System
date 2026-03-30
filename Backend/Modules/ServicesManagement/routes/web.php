<?php

use Illuminate\Support\Facades\Route;
use Modules\ServicesManagement\app\Http\Controllers\ServicesManagementController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('servicesmanagements', ServicesManagementController::class)->names('servicesmanagement');
});
