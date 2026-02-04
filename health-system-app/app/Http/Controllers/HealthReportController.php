<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HealthReportController extends Controller
{
    /**
     * Display the reports index page
     */
    public function index()
    {
        return view('health.reports.index');
    }

    /**
     * Generate a report based on form input
     */
    public function generate(Request $request)
    {
        $type = $request->input('report_type');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        
        return redirect()->route('health.reports.' . $type, [
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);
    }

    /**
     * Generate demographic report
     */
    public function generateDemographicReport(Request $request)
    {
        $report = [
            'title' => 'Demographic Report',
            'total_residents' => 1500,
            'with_health_profile' => 1200,
            'coverage_rate' => 80,
            'pregnant_women' => 45,
            'age_distribution' => [
                '0-12' => 300,
                '13-18' => 200,
                '19-35' => 450,
                '36-60' => 400,
                '60+' => 150,
            ],
            'gender_distribution' => [
                'male' => 720,
                'female' => 780,
            ],
        ];

        $generated_date = now()->format('F j, Y');
        $generated_time = now()->format('g:i A');

        return view('reports.health-report', [
            'report' => $report,
            'report_type' => 'demographic',
            'generated_date' => $generated_date,
            'generated_time' => $generated_time,
        ]);
    }

    /**
     * Generate clinic report
     */
    public function generateClinicReport(Request $request)
    {
        $report = [
            'title' => 'Clinic Visit Report',
            'total_visits' => 500,
            'average_daily_visits' => 25,
            'followup_rate' => 60,
            'visit_types' => [
                'consultation' => 300,
                'followup' => 150,
                'vaccination' => 50,
            ],
            'common_diagnoses' => collect([
                'Common Cold' => 120,
                'Flu' => 80,
                'Hypertension' => 60,
                'Diabetes' => 40,
                'Asthma' => 30,
            ]),
        ];

        $generated_date = now()->format('F j, Y');
        $generated_time = now()->format('g:i A');

        return view('reports.health-report', [
            'report' => $report,
            'report_type' => 'clinic',
            'generated_date' => $generated_date,
            'generated_time' => $generated_time,
        ]);
    }

    /**
     * Generate vaccination report
     */
    public function generateVaccinationReport()
    {
        return view('reports.health-report', [
            'report' => ['title' => 'Vaccination Report'],
            'report_type' => 'vaccination',
            'generated_date' => now()->format('F j, Y'),
            'generated_time' => now()->format('g:i A'),
        ]);
    }

    /**
     * Generate maternal health report
     */
    public function generateMaternalReport()
    {
        return view('reports.health-report', [
            'report' => ['title' => 'Maternal Health Report'],
            'report_type' => 'maternal',
            'generated_date' => now()->format('F j, Y'),
            'generated_time' => now()->format('g:i A'),
        ]);
    }

    /**
     * Generate health program report
     */
    public function generateProgramReport()
    {
        return view('reports.health-report', [
            'report' => ['title' => 'Health Program Report'],
            'report_type' => 'program',
            'generated_date' => now()->format('F j, Y'),
            'generated_time' => now()->format('g:i A'),
        ]);
    }

    /**
     * Download PDF version of report
     */
    public function downloadPDF($type)
    {
        return redirect()->back()->with('error', 'PDF feature not yet implemented');
    }
}