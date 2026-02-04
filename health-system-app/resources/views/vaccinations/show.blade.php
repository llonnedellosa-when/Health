@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Vaccination Details</h1>
                    <p class="text-gray-600">View vaccination record information</p>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('vaccinations.index') }}" 
                       class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-600">
                        Back to List
                    </a>
                    <a href="{{ route('vaccinations.edit', $vaccination) }}" 
                       class="inline-flex items-center px-4 py-2 bg-green-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-600">
                        Edit
                    </a>
                </div>
            </div>
        </div>

        <!-- Vaccination Details -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <!-- Basic Info -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Patient Information</h3>
                        <dl class="space-y-3">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Patient Name</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ $vaccination->resident->first_name ?? 'N/A' }} {{ $vaccination->resident->last_name ?? '' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Resident ID</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $vaccination->resident->resident_id ?? 'N/A' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Age</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    @if(isset($vaccination->resident->date_of_birth))
                                        {{ \Carbon\Carbon::parse($vaccination->resident->date_of_birth)->age }} years
                                    @else
                                        N/A
                                    @endif
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Vaccine Information</h3>
                        <dl class="space-y-3">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Vaccine Type</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ ucfirst($vaccination->vaccine_type) }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Vaccine Name</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $vaccination->vaccine_name ?? 'Not specified' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Dose</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ $vaccination->dose_number ?? '1' }} of {{ $vaccination->total_doses ?? '1' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Status</dt>
                                <dd class="mt-1">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        {{ $vaccination->status == 'administered' ? 'bg-green-100 text-green-800' : 
                                           ($vaccination->status == 'scheduled' ? 'bg-blue-100 text-blue-800' : 
                                           ($vaccination->status == 'missed' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800')) }}">
                                        {{ ucfirst($vaccination->status) }}
                                    </span>
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <!-- Date & Provider Info -->
                <div class="border-t border-gray-200 pt-6 mb-8">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <h4 class="text-sm font-medium text-gray-700">Vaccination Date</h4>
                            <p class="mt-1 text-sm text-gray-900">
                                {{ \Carbon\Carbon::parse($vaccination->vaccination_date)->format('F d, Y') }}
                                @if($vaccination->vaccination_time)
                                    at {{ \Carbon\Carbon::parse($vaccination->vaccination_time)->format('h:i A') }}
                                @endif
                            </p>
                        </div>
                        
                        <div>
                            <h4 class="text-sm font-medium text-gray-700">Next Dose Date</h4>
                            <p class="mt-1 text-sm text-gray-900">
                                @if($vaccination->next_dose_date)
                                    {{ \Carbon\Carbon::parse($vaccination->next_dose_date)->format('F d, Y') }}
                                    <span class="text-gray-500 block">
                                        ({{ \Carbon\Carbon::parse($vaccination->next_dose_date)->diffForHumans() }})
                                    </span>
                                @else
                                    <span class="text-gray-400">No next dose scheduled</span>
                                @endif
                            </p>
                        </div>
                        
                        <div>
                            <h4 class="text-sm font-medium text-gray-700">Healthcare Provider</h4>
                            <p class="mt-1 text-sm text-gray-900">
                                {{ $vaccination->healthcare_provider ?? 'Not specified' }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Notes -->
                @if($vaccination->notes)
                    <div class="border-t border-gray-200 pt-6">
                        <h4 class="text-sm font-medium text-gray-700 mb-2">Notes / Observations</h4>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-sm text-gray-900 whitespace-pre-line">{{ $vaccination->notes }}</p>
                        </div>
                    </div>
                @endif

                <!-- Timestamps -->
                <div class="border-t border-gray-200 pt-6 mt-6">
                    <div class="text-sm text-gray-500">
                        Created: {{ $vaccination->created_at->format('M d, Y h:i A') }}
                        @if($vaccination->updated_at != $vaccination->created_at)
                            <br>Updated: {{ $vaccination->updated_at->format('M d, Y h:i A') }}
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection