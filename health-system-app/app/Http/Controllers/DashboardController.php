<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Resident;
use App\Models\ClinicVisit;
use App\Models\Appointment;
use App\Models\Inventory;
use App\Models\Vaccination;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            // BASIC STATS ONLY - No complex queries
            $stats = [
                'total_residents' => Resident::count(),
                'today_appointments' => Appointment::whereDate('appointment_date', today())->count(),
                'low_stock_items' => Inventory::whereColumn('current_stock', '<', 'minimum_stock')->count(),
                'pending_vaccinations' => Vaccination::where('status', 'pending')->count(),
            ];

            // Simple monthly data
            $monthlyData = [
                'months' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                'counts' => array_fill(0, 12, 0)
            ];

            // Simple age distribution
            $ageDistribution = [0, 0, 0, 0];

            // Simple recent activities
            $recentActivities = [
                [
                    'title' => 'System Online',
                    'description' => 'Health System is running',
                    'time' => 'Just now',
                    'icon' => 'check-circle',
                    'color' => 'green'
                ]
            ];

            // Empty collections
            $todayAppointments = collect();
            $lowStockItems = collect();

            return view('dashboard.index', compact(
                'stats',
                'monthlyData',
                'ageDistribution',
                'recentActivities',
                'todayAppointments',
                'lowStockItems'
            ));

        } catch (\Exception $e) {
            // Fallback to simple data
            $stats = [
                'total_residents' => 0,
                'today_appointments' => 0,
                'low_stock_items' => 0,
                'pending_vaccinations' => 0,
            ];
            
            $monthlyData = [
                'months' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                'counts' => array_fill(0, 12, 0)
            ];
            
            $ageDistribution = [0, 0, 0, 0];
            $recentActivities = [];
            $todayAppointments = collect();
            $lowStockItems = collect();

            return view('dashboard.index', compact(
                'stats',
                'monthlyData',
                'ageDistribution',
                'recentActivities',
                'todayAppointments',
                'lowStockItems'
            ));
        }
    }
}