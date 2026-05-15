<?php


namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    /**
        * Display a listing of the whatever is here.
     */
    public function index()
    {
        // Get all equipment, newest first
        $equipment = Equipment::latest()->get();

        // Return the view with equipment data
        return view('equipment.index', compact('equipment'));
    }


    public function create()
    {
        return view('equipment.create');
    }

    public function store(Request $request)
    {
        // Validate the form data
        $validated = $request->validate([
            'equipment_name'   => 'required|string|max:255',
            'category'        => 'required|string|max:255',
            'daily_rental_rate' => 'required|numeric|min:0',
            'maintenance_date' => 'required|date',
            'status'          => 'nullable|string|',
            'description'     => 'nullable|string',

        ]);

        // Create a new Equipment record using the validated data
        Equipment::create($validated);

        // Redirect to the equipment list with a success message
        return redirect()->route('equipment.index')
                         ->with('success', 'Equipment added successfully.');
    }


    public function show(Equipment $equipment)
    {
        return view('equipment.show', compact('equipment'));
    }

  //Edit //
    public function edit(Equipment $equipment)
    {
        return view('equipment.edit', compact('equipment'));
    }

    /**
     * Updates
     */
    public function update(Request $request, Equipment $equipment)
    {
        // Validate the form data
        $validated = $request->validate([
            'equipment_name'   => 'required|string|max:255',
            'category'        => 'required|string|max:255',
            'daily_rental_rate' => 'required|decimal|min:0',
            'maintenance_date' => 'required|date',
            'status'          => 'required|in:Available,Out of Stock,Expired',
            'description'     => 'nullable|string',
        ]);

        // Update the equipment record
        $equipment->update($validated);

        // Redirect to the equipment list with a success message
        return redirect()->route('equipment.index')
                         ->with('success', 'Equipment updated successfully.');
    }


    public function destroy(Equipment $equipment)
    {
        // Delete the equipment record
        $equipment->delete();

        return redirect()->route('equipment.index')
                         ->with('success', 'Equipment deleted successfully.');
    }
}
