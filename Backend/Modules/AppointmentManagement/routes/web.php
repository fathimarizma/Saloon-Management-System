<?php

use Illuminate\Support\Facades\Route;
use Modules\AppointmentManagement\app\Http\Controllers\AppointmentManagementController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('appointmentmanagements', AppointmentManagementController::class)->names('appointmentmanagement');
});
