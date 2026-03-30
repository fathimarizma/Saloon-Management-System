<?php

namespace Modules\ReportMaanagement\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\ServicesManagement\app\Models\Service;

class ServiceReportController extends Controller
{
    /**
     * Get full monthly income report
     */
    public function index()
    {
        $services = Service::all();

        $monthlyIncome = [];
        $serviceSummary = [];
        $categorySummary = [];

        foreach ($services as $service) {
            $salesCount = rand(1, 20); // temporary testing logic
            $totalIncome = $service->price * $salesCount;

            $monthlyIncome[] = [
                'id' => $service->id,
                'name' => $service->name,
                'category' => $service->category,
                'price' => $service->price,
                'salesCount' => $salesCount,
                'totalIncome' => $totalIncome
            ];
        }

        // Service summary
        foreach ($monthlyIncome as $item) {
            $serviceSummary[] = [
                'service' => $item['name'],
                'totalBookings' => $item['salesCount'],
                'totalIncome' => $item['totalIncome']
            ];
        }

        // Category summary
        $categoryMap = [];

        foreach ($monthlyIncome as $item) {
            $category = $item['category'] ?? 'Uncategorized';

            if (!isset($categoryMap[$category])) {
                $categoryMap[$category] = [
                    'totalBookings' => 0,
                    'totalIncome' => 0
                ];
            }

            $categoryMap[$category]['totalBookings'] += $item['salesCount'];
            $categoryMap[$category]['totalIncome'] += $item['totalIncome'];
        }

        foreach ($categoryMap as $category => $data) {
            $categorySummary[] = [
                'category' => $category,
                'totalBookings' => $data['totalBookings'],
                'totalIncome' => $data['totalIncome']
            ];
        }

        return response()->json([
            'monthlyIncome' => $monthlyIncome,
            'serviceSummary' => $serviceSummary,
            'categorySummary' => $categorySummary
        ]);
    }

    /**
     * Get report for a specific service
     */
    public function show($id)
    {
        $service = Service::findOrFail($id);

        $salesCount = rand(1, 20);
        $totalIncome = $service->price * $salesCount;

        return response()->json([
            'id' => $service->id,
            'name' => $service->name,
            'category' => $service->category,
            'price' => $service->price,
            'salesCount' => $salesCount,
            'totalIncome' => $totalIncome
        ]);
    }

    /**
     * (Optional) Store custom report data - not usually needed
     */
    public function store(Request $request)
    {
        return response()->json([
            'message' => 'Store method not required for generated reports'
        ]);
    }

    /**
     * (Optional) Update report - not usually needed
     */
    public function update(Request $request, $id)
    {
        return response()->json([
            'message' => 'Update method not required for generated reports'
        ]);
    }

    /**
     * (Optional) Delete report - not usually needed
     */
    public function destroy($id)
    {
        return response()->json([
            'message' => 'Delete method not required for generated reports'
        ]);
    }
}
