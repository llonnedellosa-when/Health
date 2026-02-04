<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use App\Models\ClinicVisit;
use App\Models\Appointment;
use App\Models\Inventory;
use App\Models\Vaccination;
use Illuminate\Http\Request;
use Carbon\Carbon;
use PDF;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function generate(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:monthly,vaccination,inventory,demographic,clinic',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $reportData = $this->generateReportData(
            $request->report_type,
            $request->start_date,
            $request->end_date
        );

        return view('reports.show', compact('reportData'));
    }

    private function generateReportData($type, $startDate, $endDate)
    {
        switch ($type) {
            case 'monthly':
                return $this->generateMonthlyReport($startDate, $endDate);
            case 'vaccination':
                return $this->generateVaccinationReport($startDate, $endDate);
            case 'inventory':
                return $this->generateInventoryReport();
            case 'demographic':
                return $this->generateDemographicReport();
            case 'clinic':
                return $this->generateClinicReport($startDate, $endDate);
            default:
                return [];
        }
    }

    private function generateMonthlyReport($startDate, $endDate)
    {
        // Clinic visits summary
        $clinicVisits = ClinicVisit::whereBetween('visit_date', [$startDate, $endDate])
            ->count();

        $appointments = Appointment::whereBetween('appointment_date', [$startDate, $endDate])
            ->count();

        $newResidents = Resident::whereBetween('created_at', [$startDate, $endDate])
            ->count();

        $vaccinations = Vaccination::whereBetween('vaccination_date', [$startDate, $endDate])
            ->count();

        // Common diagnoses - FIXED: Using DB facade correctly
        $commonDiagnoses = ClinicVisit::select('diagnosis', DB::raw('COUNT(*) as count'))
            ->whereBetween('visit_date', [$startDate, $endDate])
            ->whereNotNull('diagnosis')
            ->groupBy('diagnosis')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();

        $clinicVisitsData = ClinicVisit::with('resident')
            ->whereBetween('visit_date', [$startDate, $endDate])
            ->limit(20)
            ->get();

        return [
            'type' => 'Monthly Health Report',
            'period' => $startDate . ' to ' . $endDate,
            'summary' => [
                ['label' => 'Clinic Visits', 'value' => $clinicVisits],
                ['label' => 'Appointments', 'value' => $appointments],
                ['label' => 'New Residents', 'value' => $newResidents],
                ['label' => 'Vaccinations', 'value' => $vaccinations],
            ],
            'data' => [
                'common_diagnoses' => $commonDiagnoses,
            ],
            'headers' => ['Date', 'Resident', 'Diagnosis', 'Treatment'],
            'rows' => $clinicVisitsData->map(function ($visit) {
                return [
                    $visit->visit_date,
                    $visit->resident ? $visit->resident->full_name : 'N/A', // Using accessor safely
                    $visit->diagnosis ?? 'N/A',
                    $visit->prescription ?? 'N/A',
                ];
            })->toArray()
        ];
    }

    private function generateVaccinationReport($startDate, $endDate)
    {
        $vaccinations = Vaccination::with('resident')
            ->whereBetween('vaccination_date', [$startDate, $endDate])
            ->get();

        $byType = $vaccinations->groupBy('vaccine_type')
            ->map(function ($group) {
                return $group->count();
            });

        return [
            'type' => 'Vaccination Report',
            'period' => $startDate . ' to ' . $endDate,
            'summary' => [
                ['label' => 'Total Vaccinations', 'value' => $vaccinations->count()],
                ['label' => 'Vaccine Types', 'value' => $byType->count()],
                ['label' => 'Residents Vaccinated', 'value' => $vaccinations->pluck('resident_id')->unique()->count()],
            ],
            'data' => [
                'by_type' => $byType,
            ],
            'headers' => ['Date', 'Resident', 'Vaccine Type', 'Dose', 'Next Due'],
            'rows' => $vaccinations->map(function ($vaccination) {
                return [
                    $vaccination->vaccination_date,
                    $vaccination->resident ? $vaccination->resident->full_name : 'N/A',
                    $vaccination->vaccine_type,
                    $vaccination->dose_number,
                    $vaccination->next_due_date,
                ];
            })->toArray()
        ];
    }

    private function generateInventoryReport()
    {
        $inventory = Inventory::all();
        
        // FIXED: Using DB::raw correctly in where clause
        $lowStock = $inventory->filter(function ($item) {
            return $item->current_stock < $item->minimum_stock && $item->current_stock > 0;
        })->count();
        
        $outOfStock = $inventory->where('current_stock', 0)->count();
        
        $totalValue = $inventory->sum(function ($item) {
            return $item->current_stock * $item->unit_price;
        });

        return [
            'type' => 'Inventory Report',
            'period' => 'As of ' . now()->format('Y-m-d'),
            'summary' => [
                ['label' => 'Total Items', 'value' => $inventory->count()],
                ['label' => 'Total Value', 'value' => '₱' . number_format($totalValue, 2)],
                ['label' => 'Low Stock Items', 'value' => $lowStock],
                ['label' => 'Out of Stock', 'value' => $outOfStock],
            ],
            'data' => [
                'by_category' => $inventory->groupBy('category')
                    ->map(function ($group) {
                        return $group->count();
                    }),
            ],
            'headers' => ['Item Code', 'Item Name', 'Category', 'Stock', 'Unit Price', 'Total Value'],
            'rows' => $inventory->map(function ($item) {
                return [
                    $item->item_code,
                    $item->item_name,
                    ucfirst($item->category),
                    $item->current_stock . ' ' . $item->unit,
                    '₱' . number_format($item->unit_price, 2),
                    '₱' . number_format($item->current_stock * $item->unit_price, 2),
                ];
            })->toArray()
        ];
    }

    private function generateDemographicReport()
    {
        $residents = Resident::all();
        
        $genderDistribution = $residents->groupBy('gender')
            ->map(function ($group) {
                return $group->count();
            });
        
        $ageGroups = [
            '0-12' => $residents->filter(fn($r) => Carbon::parse($r->date_of_birth)->age <= 12)->count(),
            '13-19' => $residents->filter(fn($r) => Carbon::parse($r->date_of_birth)->age >= 13 && 
                                                    Carbon::parse($r->date_of_birth)->age <= 19)->count(),
            '20-59' => $residents->filter(fn($r) => Carbon::parse($r->date_of_birth)->age >= 20 && 
                                                    Carbon::parse($r->date_of_birth)->age <= 59)->count(),
            '60+' => $residents->filter(fn($r) => Carbon::parse($r->date_of_birth)->age >= 60)->count(),
        ];

        return [
            'type' => 'Demographic Report',
            'period' => 'As of ' . now()->format('Y-m-d'),
            'summary' => [
                ['label' => 'Total Residents', 'value' => $residents->count()],
                ['label' => 'Active Residents', 'value' => $residents->where('status', 'active')->count()],
                ['label' => 'Male', 'value' => $genderDistribution['male'] ?? 0],
                ['label' => 'Female', 'value' => $genderDistribution['female'] ?? 0],
            ],
            'data' => [
                'age_groups' => $ageGroups,
                'gender_distribution' => $genderDistribution,
            ],
            'headers' => ['Resident ID', 'Name', 'Age', 'Gender', 'Civil Status', 'Occupation'],
            'rows' => $residents->map(function ($resident) {
                return [
                    $resident->resident_id,
                    $resident->first_name . ' ' . $resident->last_name,
                    Carbon::parse($resident->date_of_birth)->age,
                    ucfirst($resident->gender),
                    ucfirst($resident->civil_status),
                    $resident->occupation ?? 'N/A',
                ];
            })->toArray()
        ];
    }

    private function generateClinicReport($startDate, $endDate)
    {
        $clinicVisits = ClinicVisit::with('resident')
            ->whereBetween('visit_date', [$startDate, $endDate])
            ->get();

        $byType = $clinicVisits->groupBy('visit_type')
            ->map(function ($group) {
                return $group->count();
            });

        $commonDiagnoses = $clinicVisits->whereNotNull('diagnosis')
            ->groupBy('diagnosis')
            ->map(function ($group) {
                return $group->count();
            })
            ->sortDesc()
            ->take(10);

        return [
            'type' => 'Clinic Visits Report',
            'period' => $startDate . ' to ' . $endDate,
            'summary' => [
                ['label' => 'Total Visits', 'value' => $clinicVisits->count()],
                ['label' => 'Unique Patients', 'value' => $clinicVisits->pluck('resident_id')->unique()->count()],
                ['label' => 'Consultations', 'value' => $byType['consultation'] ?? 0],
                ['label' => 'Follow-ups', 'value' => $byType['follow_up'] ?? 0],
            ],
            'data' => [
                'by_type' => $byType,
                'common_diagnoses' => $commonDiagnoses,
            ],
            'headers' => ['Date', 'Patient', 'Visit Type', 'Diagnosis', 'Treatment'],
            'rows' => $clinicVisits->map(function ($visit) {
                return [
                    $visit->visit_date,
                    $visit->resident ? $visit->resident->full_name : 'N/A',
                    ucfirst(str_replace('_', ' ', $visit->visit_type)),
                    $visit->diagnosis ?? 'N/A',
                    $visit->prescription ?? 'N/A',
                ];
            })->toArray()
        ];
    }

    public function export($type)
    {
        // For now, redirect to generate page
        // In production, implement PDF/Excel export
        return redirect()->route('reports.index')
            ->with('info', 'Export feature coming soon!');
    }
}