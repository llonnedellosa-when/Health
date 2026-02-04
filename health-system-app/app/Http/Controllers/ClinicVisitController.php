<?php

namespace App\Http\Controllers;

use App\Models\ClinicVisit;
use App\Models\Resident;
use Illuminate\Http\Request;

class ClinicVisitController extends Controller
{
    public function index(Request $request)
    {
        $query = ClinicVisit::with('resident');
        
        if ($request->has('date')) {
            $query->whereDate('visit_date', $request->date);
        }
        
        if ($request->has('type') && $request->type != 'all') {
            $query->where('visit_type', $request->type);
        }
        
        $visits = $query->latest()->paginate(10);
        
        return view('clinic-visits.index', compact('visits'));
    }

    public function create()
    {
        $residents = Resident::where('status', 'active')->get();
        return view('clinic-visits.create', compact('residents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'resident_id' => 'required|exists:residents,id',
            'visit_date' => 'required|date',
            'visit_time' => 'required',
            'visit_type' => 'required|in:consultation,follow_up,emergency,checkup',
            'symptoms' => 'required|string',
            'diagnosis' => 'nullable|string',
            'prescription' => 'nullable|string',
            'blood_pressure' => 'nullable|string',
            'temperature' => 'nullable|numeric',
            'weight' => 'nullable|numeric',
            'height' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);
        
        ClinicVisit::create($validated);
        
        return redirect()->route('clinic-visits.index')
            ->with('success', 'Clinic visit recorded successfully.');
    }

    public function show(ClinicVisit $clinicVisit)
    {
        return view('clinic-visits.show', compact('clinicVisit'));
    }

    public function edit(ClinicVisit $clinicVisit)
    {
        $residents = Resident::where('status', 'active')->get();
        return view('clinic-visits.edit', compact('clinicVisit', 'residents'));
    }

    public function update(Request $request, ClinicVisit $clinicVisit)
    {
        $validated = $request->validate([
            'resident_id' => 'required|exists:residents,id',
            'visit_date' => 'required|date',
            'visit_time' => 'required',
            'visit_type' => 'required|in:consultation,follow_up,emergency,checkup',
            'symptoms' => 'required|string',
            'diagnosis' => 'nullable|string',
            'prescription' => 'nullable|string',
            'blood_pressure' => 'nullable|string',
            'temperature' => 'nullable|numeric',
            'weight' => 'nullable|numeric',
            'height' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);
        
        $clinicVisit->update($validated);
        
        return redirect()->route('clinic-visits.index')
            ->with('success', 'Clinic visit updated successfully.');
    }

    public function destroy(ClinicVisit $clinicVisit)
    {
        $clinicVisit->delete();
        
        return redirect()->route('clinic-visits.index')
            ->with('success', 'Clinic visit deleted successfully.');
    }
}