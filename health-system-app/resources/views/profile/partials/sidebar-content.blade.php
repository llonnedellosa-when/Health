<!-- Logo -->
<div class="flex items-center flex-shrink-0 px-4">
    <i class="fas fa-heartbeat text-2xl text-purple-400 mr-3"></i>
    <span class="text-xl font-bold text-white">{{ config('app.name', 'Barangay Health') }}</span>
</div>

<!-- Navigation -->
<nav class="mt-5 flex-1 flex flex-col divide-y divide-gray-800 overflow-y-auto" aria-label="Sidebar">
    <div class="px-2 space-y-1">
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" 
           class="{{ Request::routeIs('dashboard') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}
                  group flex items-center px-2 py-2 text-sm font-medium rounded-md">
            <i class="fas fa-tachometer-alt mr-3 text-gray-400 group-hover:text-gray-300"></i>
            Dashboard
        </a>
        
        <!-- Residents -->
        <a href="{{ route('residents.index') }}" 
           class="{{ Request::routeIs('residents.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}
                  group flex items-center px-2 py-2 text-sm font-medium rounded-md">
            <i class="fas fa-users mr-3 text-gray-400 group-hover:text-gray-300"></i>
            Residents
        </a>
        
        <!-- Clinic Visits -->
        <a href="{{ route('clinic-visits.index') }}" 
           class="{{ Request::routeIs('clinic-visits.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}
                  group flex items-center px-2 py-2 text-sm font-medium rounded-md">
            <i class="fas fa-stethoscope mr-3 text-gray-400 group-hover:text-gray-300"></i>
            Clinic Visits
        </a>
        
        <!-- Vaccinations -->
        <a href="{{ route('vaccinations.index') }}" 
           class="{{ Request::routeIs('vaccinations.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}
                  group flex items-center px-2 py-2 text-sm font-medium rounded-md">
            <i class="fas fa-syringe mr-3 text-gray-400 group-hover:text-gray-300"></i>
            Vaccinations
        </a>
        
        <!-- Maternal Health -->
        <a href="{{ route('maternal-health.index') }}" 
           class="{{ Request::routeIs('maternal-health.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}
                  group flex items-center px-2 py-2 text-sm font-medium rounded-md">
            <i class="fas fa-baby mr-3 text-gray-400 group-hover:text-gray-300"></i>
            Maternal Health
        </a>
    </div>
    
    <div class="pt-6 px-2 space-y-1">
        <!-- Inventory -->
        <a href="{{ route('inventory.index') }}" 
           class="{{ Request::routeIs('inventory.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}
                  group flex items-center px-2 py-2 text-sm font-medium rounded-md">
            <i class="fas fa-pills mr-3 text-gray-400 group-hover:text-gray-300"></i>
            Inventory
        </a>
        
        <!-- Appointments -->
        <a href="{{ route('appointments.index') }}" 
           class="{{ Request::routeIs('appointments.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}
                  group flex items-center px-2 py-2 text-sm font-medium rounded-md">
            <i class="fas fa-calendar-alt mr-3 text-gray-400 group-hover:text-gray-300"></i>
            Appointments
        </a>
        
        <!-- Reports -->
        <a href="{{ route('reports.index') }}" 
           class="{{ Request::routeIs('reports.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}
                  group flex items-center px-2 py-2 text-sm font-medium rounded-md">
            <i class="fas fa-chart-bar mr-3 text-gray-400 group-hover:text-gray-300"></i>
            Reports
        </a>
        
        <!-- Settings -->
        <a href="{{ route('settings.index') }}" 
           class="{{ Request::routeIs('settings.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}
                  group flex items-center px-2 py-2 text-sm font-medium rounded-md">
            <i class="fas fa-cog mr-3 text-gray-400 group-hover:text-gray-300"></i>
            Settings
        </a>
    </div>
</nav>

<!-- User Profile -->
<div class="flex-shrink-0 flex border-t border-gray-800 p-4">
    <div class="flex items-center">
        <div>
            <div class="text-base font-medium text-white">{{ Auth::user()->name ?? 'Admin User' }}</div>
            <div class="text-sm font-medium text-gray-400">Administrator</div>
        </div>
    </div>
</div>