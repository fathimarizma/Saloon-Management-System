<?php

namespace Modules\ReportMaanagement\app\Http\Controllers;
use Illuminate\Http\Request;
use Modules\CustomerManagement\app\Models\Customer;

class CustomerReportController
{
    //Get all customers
    public function getAllCustomers()
    {
        try {
            $customers = Customer::all();
            return response()->json(['customers' => $customers], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch customers', 'message' => $e->getMessage()], 500);
        }
    }

    //select a customer by name
    public function getCustomerByName(Request $request)
    {
        try {
            $name = $request->name;
            $customer = Customer::where('name', $name)->first();

            if ($customer) {
                return response()->json(['customer' => $customer], 200);
            } else {
                return response()->json(['message' => 'Customer not found'], 404);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch customer', 'message' => $e->getMessage()], 500);
        }
    }

     // Get customers by single date
    public function getCustomerByDate(Request $request)
    {
        try {
            $request->validate([
                'date' => 'required|date',
            ]);

            $customers = Customer::whereDate('registered_date', $request->date)->get();

            return response()->json(['customers' => $customers], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch customers by date', 'message' => $e->getMessage()], 500);
        }
    }

    //get total number of customers
    public function getTotalCustomers()
    {
        try {
            $totalCustomers = Customer::count();
            return response()->json(['total_customers' => $totalCustomers], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to count customers', 'message' => $e->getMessage()], 500);
        }
    }

    //export report to pdf
    // public function exportToPDF()
    // {
    //     try {
    //         $customers = Customer::all();
    //         $pdf = PDF::loadView('customer_report', ['customers' => $customers]);
    //         return $pdf->download('customer_report.pdf');
    //     } catch (\Exception $e) {
    //         return response()->json(['error' => 'Failed to generate PDF', 'message' => $e->getMessage()], 500);
    //     }
    // }


}