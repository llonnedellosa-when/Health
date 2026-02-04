@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Clinic Visits</h1>
                    <p class="text-gray-600">Manage patient clinic visits</p>
                </div>
                <div>
                    <a href="{{ route('clinic-visits.create') }}" 
                       class="inline-flex items-center px-4 py-2 bg-blue-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-600">
                        Record New Visit
                    </a>
                </div>
            </div>
        </div>

        <!-- Search and Filter -->
        <div class="mb-6 bg-white rounded-lg shadow-sm p-4">
            <form action="{{ route('clinic-visits.index') }}" method="GET" class="space-y-4 md:space-y-0 md:flex md:space-x-4">
                <div class="flex-1">
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}"
                           placeholder="Search by patient name or diagnosis..."
                           class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <select name="type" 
                            class="px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Visit Types</option>
                        <option value="checkup" {{ request('type') == 'checkup' ? 'selected' : '' }}>Checkup</option>
                        <option value="consultation" {{ request('type') == 'consultation' ? 'selected' : '' }}>Consultation</option>
                        <option value="emergency" {{ request('type') == 'emergency' ? 'selected' : '' }}>Emergency</option>
                        <option value="followup" {{ request('type') == 'followup' ? 'selected' : '' }}>Follow-up</option>
                    </select>
                </div>
                <div>
                    <input type="date" 
                           name="date" 
                           value="{{ request('date') }}"
                           class="px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                </div>
                <button type="submit" 
                        class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                    Search
                </button>
                @if(request()->anyFilled(['search', 'type', 'date']))
                    <a href="{{ route('clinic-visits.index') }}" 
                       class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                        Clear
                    </a>
                @endif
            </form>
        </div>

        <!-- Visits Table -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            @if($visits->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Visit Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Diagnosis</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($visits as $visit)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $visit->resident->first_name ?? 'N/A' }} {{ $visit->resident->last_name ?? '' }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            Age: {{ isset($visit->resident->date_of_birth) ? \Carbon\Carbon::parse($visit->resident->date_of_birth)->age : 'N/A' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            {{ \Carbon\Carbon::parse($visit->visit_date)->format('M d, Y') }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ \Carbon\Carbon::parse($visit->visit_time)->format('h:i A') ?? 'N/A' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            {{ $visit->visit_type == 'emergency' ? 'bg-red-100 text-red-800' : 
                                               ($visit->visit_type == 'checkup' ? 'bg-green-100 text-green-800' : 
                                               ($visit->visit_type == 'consultation' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800')) }}">
                                            {{ ucfirst($visit->visit_type) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900">
                                            {{ Str::limit($visit->diagnosis ?? 'No diagnosis recorded', 50) }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ Str::limit($visit->treatment ?? 'No treatment recorded', 30) }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('clinic-visits.show', $visit) }}" 
                                               class="text-blue-600 hover:text-blue-900">
                                                View
                                            </a>
                                            <a href="{{ route('clinic-visits.edit', $visit) }}" 
                                               class="text-green-600 hover:text-green-900">
                                                Edit
                                            </a>
                                            <form action="{{ route('clinic-visits.destroy', $visit) }}" 
                                                  method="POST" 
                                                  class="inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this visit record?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="text-red-600 hover:text-red-900">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $visits->links() }}
                </div>
            @else
                <div class="px-6 py-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No clinic visits found</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        @if(request()->anyFilled(['search', 'type', 'date']))
                            Try adjusting your search criteria.
                        @else
                            Get started by recording a new clinic visit.
                        @endif
                    </p>
                    <div class="mt-6">
                        <a href="{{ route('clinic-visits.create') }}" 
                           class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-500 hover:bg-blue-600">
                            Record Visit
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection