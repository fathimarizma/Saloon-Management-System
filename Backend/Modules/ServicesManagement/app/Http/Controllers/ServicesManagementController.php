<?php

namespace Modules\ServicesManagement\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\ServicesManagement\app\Models\Service;
use Illuminate\Support\Str;

class ServicesManagementController extends Controller
{
    // GET ALL SERVICES
    public function index()
    {
        return response()->json(Service::all());
    }

    //  CREATE SERVICE
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'category' => 'nullable|string',
            'duration' => 'required|integer',
            'price' => 'required|numeric',
            'discount' => 'nullable|numeric',
            'description' => 'nullable|string',
           // 'status' => 'nullable|string',
           'status' => 'nullable|integer',
            'employee_id' => 'nullable|exists:employees,id',
            'image' => 'nullable|image|max:2048'
        ]);

        /*if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imageName = Str::random(10) . '_' . time() . '.' . $file->getClientOriginalExtension();
            $folder = public_path('uploads/services');
            if (!file_exists($folder)) mkdir($folder, 0777, true);
            $file->move($folder, $imageName);
            $data['image'] = $imageName;
        }
            */

        //  FIX: store image properly
    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('services', 'public');
        $data['image'] = $path; // correct way
    }


        $service = Service::create($data);

        return response()->json([
            'message' => 'Service created successfully',
            'data' => $service
        ]);
    }

    //  SHOW ONE SERVICE
    public function show($id)
    {
        $service = Service::findOrFail($id);
        return response()->json($service);
    }

    //  UPDATE SERVICE
    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string',
            'category' => 'nullable|string',
            'duration' => 'required|integer',
            'price' => 'required|numeric',
            'discount' => 'nullable|numeric',
            'description' => 'nullable|string',
            //'status' => 'nullable|string',
            'status' => 'nullable|integer',
            'employee_id' => 'nullable|exists:employees,id',
            'image' => 'nullable|image|max:2048'
        ]);

        /*if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imageName = Str::random(10) . '_' . time() . '.' . $file->getClientOriginalExtension();
            $folder = public_path('uploads/services');
            if (!file_exists($folder)) mkdir($folder, 0777, true);
            $file->move($folder, $imageName);
            $data['image'] = $imageName;
        }
            */

         // ✅ FIX: use storage, not uploads
    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('services', 'public');
        $data['image'] = $path;
    }

        $service->update($data);

        return response()->json([
            'message' => 'Service updated successfully',
            'data' => $service
        ]);
    }

    //  DELETE SERVICE
    public function destroy($id)
    {
        Service::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Service deleted successfully'
        ]);
    }
}
