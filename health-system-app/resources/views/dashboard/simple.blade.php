<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Dashboard</h1>
            
            <!-- Simple Stats -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-medium text-gray-900">System Status</h3>
                    <p class="mt-2 text-green-600 font-bold">✓ Running</p>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-medium text-gray-900">Welcome</h3>
                    <p class="mt-2 text-gray-600">{{ auth()->user()->name ?? 'Admin' }}</p>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-medium text-gray-900">Quick Links</h3>
                    <div class="mt-2 space-y-2">
                        <a href="{{ route('residents.index') }}" class="block text-blue-600 hover:text-blue-800">
                            Manage Residents →
                        </a>
                        <a href="{{ route('appointments.index') }}" class="block text-blue-600 hover:text-blue-800">
                            View Appointments →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>