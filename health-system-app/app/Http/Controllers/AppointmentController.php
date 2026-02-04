<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Resident;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::with('resident');
        
        if ($request->has('date')) {
            $query->whereDate('appointment_date', $request->date);
        }
        
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }
        
        $appointments = $query->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->paginate(10);
        
        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $residents = Resident::where('status', 'active')->get();
        return view('appointments.create', compact('residents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'resident_id' => 'required|exists:residents,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'purpose' => 'required|in:checkup,vaccination,follow_up,consultation',
            'notes' => 'nullable|string',
            'status' => 'required|in:scheduled,confirmed,completed,cancelled,no_show',
        ]);
        
        Appointment::create($validated);
        
        return redirect()->route('appointments.index')
            ->with('success', 'Appointment scheduled successfully.');
    }

    public function show(Appointment $appointment)
    {
        return view('appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        $residents = Resident::where('status', 'active')->get();
        return view('appointments.edit', compact('appointment', 'residents'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'resident_id' => 'required|exists:residents,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'purpose' => 'required|in:checkup,vaccination,follow_up,consultation',
            'notes' => 'nullable|string',
            'status' => 'required|in:scheduled,confirmed,completed,cancelled,no_show',
        ]);
        
        $appointment->update($validated);
        
        return redirect()->route('appointments.index')
            ->with('success', 'Appointment updated successfully.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        
        return redirect()->route('appointments.index')
            ->with('success', 'Appointment deleted successfully.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:scheduled,confirmed,completed,cancelled,no_show',
        ]);
        
        $appointment = Appointment::findOrFail($id);
        $appointment->status = $request->status;
        $appointment->save();
        
        return redirect()->route('appointments.index')
            ->with('success', 'Appointment status updated.');
    }
}