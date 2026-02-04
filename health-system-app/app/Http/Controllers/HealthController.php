<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use App\Models\HealthProfile;
use App\Models\ClinicVisit;
use App\Models\Vaccination;
use App\Models\HealthProgram;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HealthController extends Controller
{
    public function dashboard()
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();
        
        // Quick Stats
        $stats = [
            'total_residents' => Resident::count(),
            'total_with_health_profile' => HealthProfile::count(),
            'today_visits' => ClinicVisit::whereDate('visit_date', $today)->count(),
            'month_visits' => ClinicVisit::whereDate('visit_date', '>=', $startOfMonth)->count(),
            'total_vaccinations' => Vaccination::count(),
            'active_programs' => HealthProgram::where('is_active', true)->count(),
            'upcoming_followups' => ClinicVisit::where('needs_followup', true)
                ->where('followup_date', '>=', $today)
                ->where('followup_date', '<=', $today->copy()->addDays(7))
                ->count(),
        ];

        // Recent Visits
        $recentVisits = ClinicVisit::with(['resident', 'attendedBy'])
            ->latest()
            ->take(10)
            ->get();

        // Age Distribution
        $ageDistribution = [
            'children' => Resident::where('age', '<=', 12)->count(),
            'teens' => Resident::whereBetween('age', [13, 19])->count(),
            'adults' => Resident::whereBetween('age', [20, 59])->count(),
            'seniors' => Resident::where('age', '>=', 60)->count(),
        ];

        // Gender Distribution
        $genderDistribution = Resident::selectRaw('gender, COUNT(*) as count')
            ->groupBy('gender')
            ->pluck('count', 'gender')
            ->toArray();

        // Visit Types This Month
        $visitTypes = ClinicVisit::whereDate('visit_date', '>=', $startOfMonth)
            ->selectRaw('visit_type, COUNT(*) as count')
            ->groupBy('visit_type')
            ->pluck('count', 'visit_type')
            ->toArray();

        // Top Diagnoses
        $topDiagnoses = ClinicVisit::whereNotNull('diagnosis')
            ->selectRaw('diagnosis, COUNT(*) as count')
            ->groupBy('diagnosis')
            ->orderBy('count', 'desc')
            ->take(5)
            ->pluck('count', 'diagnosis')
            ->toArray();

        return view('health.dashboard', compact(
            'stats', 'recentVisits', 'ageDistribution', 
            'genderDistribution', 'visitTypes', 'topDiagnoses'
        ));
    }

    public function indexResidents(Request $request)
    {
        $query = Resident::with('healthProfile');
        
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('middle_name', 'like', "%{$search}%");
            });
        }

        if ($request->has('age_group')) {
            switch($request->age_group) {
                case 'children': $query->where('age', '<=', 12); break;
                case 'teens': $query->whereBetween('age', [13, 19]); break;
                case 'adults': $query->whereBetween('age', [20, 59]); break;
                case 'seniors': $query->where('age', '>=', 60); break;
            }
        }

        if ($request->has('has_health_profile')) {
            if ($request->has_health_profile == 'yes') {
                $query->whereHas('healthProfile');
            } else {
                $query->whereDoesntHave('healthProfile');
            }
        }

        $residents = $query->paginate(20);

        return view('health.residents.index', compact('residents'));
    }

    public function showResident($id)
    {
        $resident = Resident::with([
            'healthProfile', 
            'clinicVisits' => function($q) {
                $q->latest()->take(10);
            },
            'vaccinations' => function($q) {
                $q->latest();
            },
            'programParticipants.program'
        ])->findOrFail($id);

        return view('health.residents.show', compact('resident'));
    }

    public function updateHealthProfile(Request $request, $residentId)
    {
        $validated = $request->validate([
            'blood_type' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'height' => 'nullable|numeric|min:30|max:250',
            'weight' => 'nullable|numeric|min:1|max:300',
            'is_pregnant' => 'boolean',
            'pregnancy_week' => 'nullable|integer|min:1|max:42',
            'is_smoker' => 'boolean',
            'is_drinker' => 'boolean',
            'allergies' => 'nullable|array',
            'medications' => 'nullable|array',
            'chronic_conditions' => 'nullable|array',
            'philhealth_number' => 'nullable|string|max:20',
            'medical_history_notes' => 'nullable|string',
            'emergency_contact' => 'nullable|string|max:100',
            'emergency_phone' => 'nullable|string|max:20',
        ]);

        $healthProfile = HealthProfile::updateOrCreate(
            ['resident_id' => $residentId],
            $validated
        );

        // Calculate BMI if height and weight are provided
        if ($healthProfile->height && $healthProfile->weight) {
            $healthProfile->calculateBMI();
        }

        return back()->with('success', 'Health profile updated successfully.');
    }
}