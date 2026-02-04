<?php

namespace App\Http\Controllers;

use App\Models\Vaccination;
use App\Models\Resident;
use Illuminate\Http\Request;

class VaccinationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $vaccinations = Vaccination::with('resident')->latest()->paginate(15);
        $stats = null;
        return view('vaccinations.index', compact('vaccinations', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $residents = Resident::where('status', 'active')->get();
        return view('vaccinations.create', compact('residents'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'resident_id' => 'required|exists:residents,id',
            'vaccine_type' => 'required|string|max:255',
            'vaccine_name' => 'nullable|string|max:255',
            'vaccination_date' => 'required|date',
            'vaccination_time' => 'nullable|date_format:H:i',
            'dose_number' => 'required|integer|min:1',
            'total_doses' => 'nullable|integer|min:1',
            'next_dose_date' => 'nullable|date|after:vaccination_date',
            'status' => 'required|in:scheduled,administered,missed,cancelled',
            'healthcare_provider' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);
        
        Vaccination::create($validated);
        
        return redirect()->route('vaccinations.index')
            ->with('success', 'Vaccination record created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Vaccination $vaccination)
    {
        $vaccination->load('resident');
        return view('vaccinations.show', compact('vaccination'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vaccination $vaccination)
    {
        $vaccination->load('resident');
        $residents = Resident::where('status', 'active')->get();
        return view('vaccinations.edit', compact('vaccination', 'residents'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vaccination $vaccination)
    {
        $validated = $request->validate([
            'resident_id' => 'required|exists:residents,id',
            'vaccine_type' => 'required|string|max:255',
            'vaccine_name' => 'nullable|string|max:255',
            'vaccination_date' => 'required|date',
            'vaccination_time' => 'nullable|date_format:H:i',
            'dose_number' => 'required|integer|min:1',
            'total_doses' => 'nullable|integer|min:1',
            'next_dose_date' => 'nullable|date|after:vaccination_date',
            'status' => 'required|in:scheduled,administered,missed,cancelled',
            'healthcare_provider' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);
        
        $vaccination->update($validated);
        
        return redirect()->route('vaccinations.index')
            ->with('success', 'Vaccination record updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vaccination $vaccination)
    {
        $vaccination->delete();
        
        return redirect()->route('vaccinations.index')
            ->with('success', 'Vaccination record deleted successfully.');
    }
}