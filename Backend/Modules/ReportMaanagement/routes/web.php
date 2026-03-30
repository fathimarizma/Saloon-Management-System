
<?php

use Illuminate\Support\Facades\Route;
use Modules\ReportMaanagement\app\Http\Controllers\CustomerReportController;
use Modules\ReportManagement\app\Http\Controllers\ReportManagementController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('reportmanagements', CustomerReportController::class)->names('reportmanagement');
});

