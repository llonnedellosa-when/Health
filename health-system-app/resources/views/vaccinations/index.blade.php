@extends('layouts.simple')

@section('title', 'Vaccinations')

@section('content')

<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Vaccinations</h1>
                    <p class="text-gray-600">Manage patient vaccination records</p>
                </div>
                <div>
                    <a href="{{ route('vaccinations.create') }}" 
                       class="inline-flex items-center px-4 py-2 bg-blue-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition ease-in-out duration-150">
                        Add Vaccination Record
                    </a>
                </div>
            </div>
        </div>

        <!-- Search and Filter -->
        <div class="mb-6 bg-white rounded-lg shadow-sm p-4">
            <form action="{{ route('vaccinations.index') }}" method="GET" class="space-y-4 md:space-y-0 md:flex md:space-x-4">
                <div class="flex-1">
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}"
                           placeholder="Search by patient name or vaccine..."
                           class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 focus:outline-none transition duration-150 ease-in-out">
                </div>
                <div>
                    <select name="status" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 focus:outline-none">
                        <option value="">All Status</option>
                        <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                        <option value="administered" {{ request('status') == 'administered' ? 'selected' : '' }}>Administered</option>
                        <option value="missed" {{ request('status') == 'missed' ? 'selected' : '' }}>Missed</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div>
                    <select name="vaccine_type" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 focus:outline-none">
                        <option value="">All Vaccine Types</option>
                        <option value="covid" {{ request('vaccine_type') == 'covid' ? 'selected' : '' }}>COVID-19</option>
                        <option value="flu" {{ request('vaccine_type') == 'flu' ? 'selected' : '' }}>Flu</option>
                        <option value="hepatitis" {{ request('vaccine_type') == 'hepatitis' ? 'selected' : '' }}>Hepatitis</option>
                        <option value="measles" {{ request('vaccine_type') == 'measles' ? 'selected' : '' }}>Measles</option>
                        <option value="pneumonia" {{ request('vaccine_type') == 'pneumonia' ? 'selected' : '' }}>Pneumonia</option>
                        <option value="other" {{ request('vaccine_type') == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
                <button type="submit" 
                        class="w-full md:w-auto px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                    Search
                </button>
                @if(request()->anyFilled(['search', 'status', 'vaccine_type']))
                    <a href="{{ route('vaccinations.index') }}" 
                       class="w-full md:w-auto px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition duration-150 ease-in-out">
                        Clear
                    </a>
                @endif
            </form>
        </div>

        <!-- Vaccinations Table -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            @if(isset($vaccinations) && $vaccinations->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vaccine</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dose</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Next Due</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($vaccinations as $vaccination)
                                <tr class="hover:bg-gray-50 transition duration-150 ease-in-out">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $vaccination->resident->first_name ?? 'N/A' }} {{ $vaccination->resident->last_name ?? '' }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ $vaccination->resident->resident_id ?? 'No ID' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            {{ ucfirst($vaccination->vaccine_type) }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ $vaccination->vaccine_name ?? 'Not specified' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            {{ \Carbon\Carbon::parse($vaccination->vaccination_date)->format('M d, Y') }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            @if($vaccination->vaccination_time)
                                                {{ \Carbon\Carbon::parse($vaccination->vaccination_time)->format('h:i A') }}
                                            @else
                                                N/A
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        Dose {{ $vaccination->dose_number }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            @if($vaccination->next_dose_date)
                                                {{ \Carbon\Carbon::parse($vaccination->next_dose_date)->format('M d, Y') }}
                                            @else
                                                <span class="text-gray-400">N/A</span>
                                            @endif
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            @if($vaccination->next_dose_date)
                                                {{ \Carbon\Carbon::parse($vaccination->next_dose_date)->diffForHumans() }}
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('vaccinations.show', $vaccination) }}" 
                                            class="text-blue-600 hover:text-blue-900 hover:underline transition duration-150 ease-in-out"
                                            title="View details">
                                                View
                                            </a>
                                            <a href="{{ route('vaccinations.edit', $vaccination) }}" 
                                            class="text-green-600 hover:text-green-900 hover:underline transition duration-150 ease-in-out"
                                            title="Edit record">
                                                Edit
                                            </a>
                                            <form action="{{ route('vaccinations.destroy', $vaccination) }}" 
                                                method="POST" 
                                                class="inline"
                                                onsubmit="return confirm('Are you sure you want to delete this vaccination record?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="text-red-600 hover:text-red-900 hover:underline transition duration-150 ease-in-out focus:outline-none"
                                                        title="Delete record">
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
                    {{ $vaccinations->links() }}
                </div>
            @else
                <div class="px-6 py-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No vaccination records found</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        @if(request()->anyFilled(['search', 'status', 'vaccine_type']))
                            Try adjusting your search criteria.
                        @else
                            Get started by adding a new vaccination record.
                        @endif
                    </p>
                    <div class="mt-6">
                        <a href="{{ route('vaccinations.create') }}" 
                        class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-500 hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                            Add Vaccination
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection