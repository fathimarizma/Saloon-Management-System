<?php

use Illuminate\Support\Facades\Route;
use Modules\ReportMaanagement\app\Http\Controllers\ServiceReportController;

Route::prefix('v1')->group(function () {

    // GET - All reports
    Route::get('reports/services', [ServiceReportController::class, 'index']);

    // GET - Single report
    Route::get('reports/services/{id}', [ServiceReportController::class, 'show']);

    // POST - (test only)
    Route::post('reports/services', [ServiceReportController::class, 'store']);

    // PUT - (test only)
    Route::put('reports/services/{id}', [ServiceReportController::class, 'update']);

    // DELETE - (test only)
    Route::delete('reports/services/{id}', [ServiceReportController::class, 'destroy']);

});
