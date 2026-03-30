<?php

use Illuminate\Support\Facades\Route;
use Modules\CustomerManagement\app\Http\Controllers\CustomerManagementController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('customermanagements', CustomerManagementController::class)->names('customermanagement');
});


//customer CRUD operations
Route :: prefix('customer')->group(function () {

//store data to customer table
    Route :: post ('store', [CustomerManagementController::class, 'storeCustomer']);

//get all customers
    Route :: get ('getAll', [CustomerManagementController::class, 'getAllCustomers']);

//select a customer by name
    Route :: get ('getByName', [CustomerManagementController::class, 'getCustomerByName']);

//update a customer
   Route::put('updateCustomer', [CustomerManagementController::class, 'updateCustomer']);

//delete a customer
   Route::delete('deleteCustomer', [CustomerManagementController::class, 'deleteCustomer']);

//get total number of customers
   Route::get('totalCustomers', [CustomerManagementController::class, 'getTotalCustomers']);

//visit status of a customer by 0 or 1
   Route::get('visitStatus', [CustomerManagementController::class, 'getVisitStatus']);




}

);



