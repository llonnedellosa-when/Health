<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Artisan;
use App\Models\User;

// Controllers
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ResidentController;
use App\Http\Controllers\ClinicVisitController;
use App\Http\Controllers\VaccinationController;
use App\Http\Controllers\MaternalHealthController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ProfileController;

// ============ TEMPORARY AUTH BYPASS ============
// Simple auto-login for development
Route::middleware(['web'])->group(function () {
    // Auto-login on every request if not logged in
    if (!Auth::check()) {
        // Check if there's any user, if not create one
        if (User::count() === 0) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => bcrypt('password'),
            ]);
        }
        
        // Login the first user
        $user = User::first();
        if ($user) {
            Auth::login($user, true);
        }
    }
});

// ============ HOME/LANDING ============
Route::get('/', function () {
    return redirect('/dashboard');
});

// ============ AUTHENTICATION ROUTES ============
Route::get('/login', function () {
    // Already logged in? Go to dashboard
    if (Auth::check()) {
        return redirect('/dashboard');
    }
    
    // Auto-login and redirect
    $user = User::first();
    if ($user) {
        Auth::login($user, true);
    }
    return redirect('/dashboard');
})->name('login');

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');

// ============ PROTECTED ROUTES ============
Route::middleware(['web'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Residents
    Route::resource('residents', ResidentController::class);
    Route::get('residents/export', [ResidentController::class, 'export'])->name('residents.export');
    
    // Clinic Visits
    Route::resource('clinic-visits', ClinicVisitController::class);
    
    // Vaccinations
    Route::resource('vaccinations', VaccinationController::class);
    
    // Maternal Health
    Route::resource('maternal-health', MaternalHealthController::class);
    
    // Inventory
    Route::resource('inventory', InventoryController::class);
    Route::post('inventory/{id}/restock', [InventoryController::class, 'restock'])->name('inventory.restock');
    
    // Appointments
    Route::resource('appointments', AppointmentController::class);
    Route::post('appointments/{id}/status', [AppointmentController::class, 'updateStatus'])->name('appointments.status');
    
    // Reports
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('reports/generate', [ReportController::class, 'generate'])->name('reports.generate');
    Route::get('reports/export/{type}', [ReportController::class, 'export'])->name('reports.export');
    
    // Settings
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// ============ FALLBACK FOR CLEARING CACHE ============
Route::get('/clear-cache', function () {
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    return 'Cache cleared!';
});