<?php

namespace Modules\CustomerManagement\app\Http\Controllers;

use Modules\CustomerManagement\app\Models\Customer;
use Illuminate\Http\Request;

class CustomerManagementController
{
    //store data to customer table
    public function storeCustomer(Request $request)
{
    try {
        // Validate request
        $validatedData = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:customers,email',
            'phone' => 'required|string|max:20',
            'registered_date' => 'required|date',
            'status' => 'required|boolean',
        ]);

        // Create customer using create()
        Customer::create($validatedData);

        return response()->json([
            'message' => 'Customer created successfully'
        ], 201);

    } catch (\Exception $e) {

        return response()->json([
            'error' => 'Failed to create customer',
            'message' => $e->getMessage()
        ], 500);

    }
}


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

    //update a customer by id
public function updateCustomer(Request $request, $customerId)
{
    try {

        // Validate request
        $validatedData = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'nullable|email',
            'phone' => 'required|string|max:20',
            'registered_date' => 'required|date',
            'status' => 'required|boolean',
        ]);

        // Find customer using parameter id
        $existCustomer = Customer::findOrFail($customerId);

        // Update using mass assignment
        $existCustomer->update($validatedData);

        return response()->json([
            'message' => 'Customer updated successfully',
            'data' => $existCustomer
        ], 200);

    } catch (\Exception $e) {

        return response()->json([
            'error' => 'Failed to update customer',
            'message' => $e->getMessage()
        ], 500);

    }
}

    //delete a customer by id
    public function deleteCustomer(Request $request)
    {
        try {
            $id = $request->id;
            $customer = Customer::find($id);
            if ($customer) {
                $customer->delete();
                return response()->json(['message' => 'Customer deleted successfully'], 200);
            } else {
                return response()->json(['message' => 'Customer not found'], 404);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to delete customer', 'message' => $e->getMessage()], 500);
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

    //search customer visit status  by 0 or 1
    public function getVisitStatus(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'status' => 'required|boolean',
            ]);

            $status = $validatedData['status'];
            $customers = Customer::where('status', $status)->get();

            return response()->json(['status' => true, 'customers' => $customers], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch customers by status', 'message' => $e->getMessage()], 500);
        }
    }


//use save funtion for data store
 // public function storeCustomer(Request $request)
    // {
    //     try {
    //         // Validate the incoming request data
    //         $validatedData = $request->validate([
    //             'name' => 'required|string|max:100',
    //             'email' => 'required|email|unique:customers,email',
    //             'phone' => 'required|string|max:20',
    //             'registered_date' => 'required|date',
    //             'status' => 'required|boolean',
    //         ]);

    //         // Create a new customer record in the database
    //         $customer = new Customer();
    //         $customer->name = $validatedData['name'];
    //         $customer->email = $validatedData['email'];
    //         $customer->phone = $validatedData['phone'];
    //         $customer->registered_date = $validatedData['registered_date'];
    //         $customer->status = $validatedData['status'];
    //         $customer->save();

    //         return response()->json(['message' => 'Customer created successfully'], 201);
    //     } catch (\Exception $e) {
    //         return response()->json(['error' => 'Failed to create customer', 'message' => $e->getMessage()], 500);
    //     }
    // }


    //not use id for update a customer
    // public function updateCustomer(Request $request ,$customerId)
    // {
    //     try {
    //         $validatedData = $request->validate([
    //             'id' => 'required|exists:customers,id',
    //             'name' => 'required|string|max:100',
    //             'email' => 'nullable',
    //             'phone' => 'required|string|max:20',
    //             'registered_date' => 'required|date',
    //             'status' => 'required|boolean',
    //         ]);

    //         $existCustomer = Customer::find($validatedData['id']);
    //         $existCustomer->name = $validatedData['name'];
    //         $existCustomer->email = $validatedData['email'];
    //         $existCustomer->phone = $validatedData['phone'];
    //         $existCustomer->registered_date = $validatedData['registered_date'];
    //         $existCustomer->status = $validatedData['status'];
    //         $existCustomer->save();

    //         return response()->json(['message' => 'Customer updated successfully', 'data' => $existCustomer], 200);
    //     } catch (\Exception $e) {
    //         return response()->json(['error' => 'Failed to update customer', 'message' => $e->getMessage()], 500);
    //     }
    // }

}
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomerManagementController extends Controller
{
	/**
	 * Display a listing of customers.
	 */
	public function index()
	{
		//
	}

	/**
	 * Store a newly created customer.
	 */
	public function store(Request $request = null)
	{
		//
	}

	/**
	 * Display the specified customer.
	 */
	public function show($id = null)
	{
		//
	}

	/**
	 * Update the specified customer.
	 */
	public function update(Request $request = null, $id = null)
	{
		//
	}

	/**
	 * Delete the specified customer.
	 */
	public function destroy($id = null)
	{
		//
	}
}
