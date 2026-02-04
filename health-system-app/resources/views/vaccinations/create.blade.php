@extends('layouts.simple')

@section('title', 'Add Vaccination Record')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Add New Vaccination Record</h1>
                    <p class="text-gray-600">Create a new vaccination record for a resident</p>
                </div>
                <div>
                    <a href="{{ route('vaccinations.index') }}" 
                       class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-800 uppercase tracking-widest hover:bg-gray-400">
                        Back to List
                    </a>
                </div>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <form action="{{ route('vaccinations.store') }}" method="POST">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Resident Selection -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Resident <span class="text-red-500">*</span>
                            </label>
                            <select name="resident_id" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Select Resident</option>
                                @foreach($residents as $resident)
                                    <option value="{{ $resident->id }}">
                                        {{ $resident->full_name }} ({{ $resident->resident_id }}) - {{ $resident->age }} years old
                                    </option>
                                @endforeach
                            </select>
                            @error('resident_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Vaccine Type -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Vaccine Type <span class="text-red-500">*</span>
                            </label>
                            <select name="vaccine_type" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Select Vaccine Type</option>
                                <option value="covid">COVID-19</option>
                                <option value="flu">Flu</option>
                                <option value="hepatitis">Hepatitis</option>
                                <option value="measles">Measles</option>
                                <option value="pneumonia">Pneumonia</option>
                                <option value="other">Other</option>
                            </select>
                            @error('vaccine_type')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Vaccine Name -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Vaccine Name
                            </label>
                            <input type="text" name="vaccine_name"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="e.g., Pfizer-BioNTech, Moderna">
                            @error('vaccine_name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Vaccination Date -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Vaccination Date <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="vaccination_date" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                            @error('vaccination_date')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Vaccination Time -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Vaccination Time
                            </label>
                            <input type="time" name="vaccination_time"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                            @error('vaccination_time')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Dose Number -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Dose Number <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="dose_number" required min="1" value="1"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                            @error('dose_number')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Total Doses -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Total Doses in Series
                            </label>
                            <input type="number" name="total_doses" min="1" value="1"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                            @error('total_doses')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Next Dose Date -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Next Dose Date
                            </label>
                            <input type="date" name="next_dose_date"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                            @error('next_dose_date')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <select name="status" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                                <option value="scheduled">Scheduled</option>
                                <option value="administered" selected>Administered</option>
                                <option value="missed">Missed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                            @error('status')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Healthcare Provider -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Healthcare Provider
                            </label>
                            <input type="text" name="healthcare_provider"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="e.g., Dr. Santos, Nurse Cruz">
                            @error('healthcare_provider')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Notes -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Notes
                            </label>
                            <textarea name="notes" rows="3"
                                      class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                      placeholder="Any additional notes..."></textarea>
                            @error('notes')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="mt-8 flex justify-end space-x-3">
                        <a href="{{ route('vaccinations.index') }}"
                           class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                            Cancel
                        </a>
                        <button type="submit"
                                class="px-6 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Save Vaccination Record
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection