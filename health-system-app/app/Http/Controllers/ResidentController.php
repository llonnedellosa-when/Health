<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ResidentController extends Controller
{
    public function index(Request $request)
    {
        $query = Resident::query();
        
        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('resident_id', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }
        
        // Filter functionality
        if ($request->has('filter')) {
            switch ($request->filter) {
                case 'senior':
                    $query->whereRaw('TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) >= 60');
                    break;
                case 'child':
                    $query->whereRaw('TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) <= 12');
                    break;
                case 'pwd':
                    // Assuming we have a PWD field, adjust as needed
                    break;
            }
        }
        
        $residents = $query->latest()->paginate(10);
        
        return view('residents.index', compact('residents'));
    }

    public function create()
    {
        return view('residents.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female',
            'contact_number' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'civil_status' => 'required|in:single,married,widowed,separated',
            'occupation' => 'nullable|string|max:255',
            'medical_history' => 'nullable|string',
            'allergies' => 'nullable|string',
        ]);
        
        // Generate resident ID
        $lastResident = Resident::orderBy('id', 'desc')->first();
        $nextId = $lastResident ? (int) substr($lastResident->resident_id, 3) + 1 : 1;
        $validated['resident_id'] = 'BR-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);
        $validated['status'] = 'active';
        
        Resident::create($validated);
        
        return redirect()->route('residents.index')
            ->with('success', 'Resident added successfully.');
    }

    public function show(Resident $resident)
    {
        // Calculate age
        $age = Carbon::parse($resident->date_of_birth)->age;
        
        return view('residents.show', compact('resident', 'age'));
    }

    public function edit(Resident $resident)
    {
        return view('residents.edit', compact('resident'));
    }

    public function update(Request $request, Resident $resident)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female',
            'contact_number' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'civil_status' => 'required|in:single,married,widowed,separated',
            'occupation' => 'nullable|string|max:255',
            'medical_history' => 'nullable|string',
            'allergies' => 'nullable|string',
            'status' => 'required|in:active,inactive,deceased',
        ]);
        
        $resident->update($validated);
        
        return redirect()->route('residents.index')
            ->with('success', 'Resident updated successfully.');
    }

    public function destroy(Resident $resident)
    {
        $resident->delete();
        
        return redirect()->route('residents.index')
            ->with('success', 'Resident deleted successfully.');
    }

    public function export(Request $request)
    {
        // Simple export functionality - returns view for now
        $residents = Resident::all();
        return view('residents.export', compact('residents'));
    }
}