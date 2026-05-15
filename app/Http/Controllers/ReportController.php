<?php



namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;

class ReportController extends Controller
{

    public function index(Request $request)
    {
        $query = Equipment::query();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // --- Filter by Status/Type (if selected) ---
        if ($request->filled('filter')) {
            switch ($request->filter) {
                case 'In_Maintenance':
                    $query->where('status', 'In Maintenance');
                    break;
                case 'Scheduled_for_Maintenance':
                    $query->where('status', 'Scheduled for Maintenance');
                    break;
                case 'Completed_Maintenance':
                    $query->where('status', 'Completed Maintenance');
                    break;
            }
        }

        $equipments = $query->latest()->get();
        $categories = Equipment::select('category')->distinct()->pluck('category');
        $reports = $query->get ( );

        return view('reports.index', compact('equipments', 'categories', 'reports'));
    }

    public function export(Request $request)
    {
        // Start building the query (same logic as index)
        $query = Equipment::query();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('filter')) {
            switch ($request->filter) {
                case 'In_Maintenance':
                     $
                    $query->where('status', 'In Maintenance');
                    break;
                case 'Scheduled_for_Maintenance':
                    $query->where('status', 'Scheduled for Maintenance');
                    break;
                case 'Completed_Maintenance':
                    $query->where('status', 'Completed Maintenance');
                    break;
            }
        }

        $equipments = $query->latest()->get();


        return (new FastExcel($equipments))->download('equipments_report.xlsx', function ($equipment) {
            return [
                'Equipment Name' => $equipment->equipment_name,
                'Category' => $equipment->category,
                'Description' => $equipment->description,
                'Daily Rental Rate' => $equipment->daily_rental_rate,
                'Status' => $equipment->status,
            ];
        });
    }
}
