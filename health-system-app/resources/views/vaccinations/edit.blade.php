@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Edit Vaccination Record</h1>
                    <p class="text-gray-600">Update vaccination information</p>
                </div>
                <div>
                    <a href="{{ route('vaccinations.show', $vaccination) }}" 
                       class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-600">
                        View Details
                    </a>
                </div>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <form action="{{ route('vaccinations.update', $vaccination) }}" method="POST" class="p-6">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Patient Information -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-medium text-gray-900">Patient Information</h3>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Patient</label>
                            <p class="mt-1 text-sm text-gray-900">
                                {{ $vaccination->resident->first_name }} {{ $vaccination->resident->last_name }}
                                ({{ $vaccination->resident->resident_id }})
                            </p>
                            <input type="hidden" name="resident_id" value="{{ $vaccination->resident_id }}">
                        </div>
                    </div>

                    <!-- Vaccine Information -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-medium text-gray-900">Vaccine Information</h3>
                        
                        <div>
                            <label for="vaccine_type" class="block text-sm font-medium text-gray-700">Vaccine Type *</label>
                            <select name="vaccine_type" 
                                    id="vaccine_type" 
                                    required
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="covid" {{ old('vaccine_type', $vaccination->vaccine_type) == 'covid' ? 'selected' : '' }}>COVID-19</option>
                                <option value="flu" {{ old('vaccine_type', $vaccination->vaccine_type) == 'flu' ? 'selected' : '' }}>Flu</option>
                                <option value="hepatitis" {{ old('vaccine_type', $vaccination->vaccine_type) == 'hepatitis' ? 'selected' : '' }}>Hepatitis</option>
                                <option value="measles" {{ old('vaccine_type', $vaccination->vaccine_type) == 'measles' ? 'selected' : '' }}>Measles</option>
                                <option value="pneumonia" {{ old('vaccine_type', $vaccination->vaccine_type) == 'pneumonia' ? 'selected' : '' }}>Pneumonia</option>
                                <option value="other" {{ old('vaccine_type', $vaccination->vaccine_type) == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="vaccine_name" class="block text-sm font-medium text-gray-700">Vaccine Name</label>
                            <input type="text" 
                                   name="vaccine_name" 
                                   id="vaccine_name" 
                                   value="{{ old('vaccine_name', $vaccination->vaccine_name) }}"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                </div>

                <!-- Dosage Information -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Dosage Information</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="dose_number" class="block text-sm font-medium text-gray-700">Dose Number *</label>
                            <select name="dose_number" 
                                    id="dose_number" 
                                    required
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                @for($i = 1; $i <= 4; $i++)
                                    <option value="{{ $i }}" {{ old('dose_number', $vaccination->dose_number) == $i ? 'selected' : '' }}>
                                        @if($i == 4) Booster @else Dose {{ $i }} @endif
                                    </option>
                                @endfor
                            </select>
                        </div>
                        
                        <div>
                            <label for="total_doses" class="block text-sm font-medium text-gray-700">Total Doses Required</label>
                            <select name="total_doses" 
                                    id="total_doses" 
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                @for($i = 1; $i <= 4; $i++)
                                    <option value="{{ $i }}" {{ old('total_doses', $vaccination->total_doses) == $i ? 'selected' : '' }}>
                                        {{ $i }} Dose{{ $i > 1 ? 's' : '' }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700">Status *</label>
                            <select name="status" 
                                    id="status" 
                                    required
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="scheduled" {{ old('status', $vaccination->status) == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                <option value="administered" {{ old('status', $vaccination->status) == 'administered' ? 'selected' : '' }}>Administered</option>
                                <option value="missed" {{ old('status', $vaccination->status) == 'missed' ? 'selected' : '' }}>Missed</option>
                                <option value="cancelled" {{ old('status', $vaccination->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Date & Time -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="vaccination_date" class="block text-sm font-medium text-gray-700">Vaccination Date *</label>
                            <input type="date" 
                                   name="vaccination_date" 
                                   id="vaccination_date" 
                                   value="{{ old('vaccination_date', $vaccination->vaccination_date) }}"
                                   required
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <div>
                            <label for="vaccination_time" class="block text-sm font-medium text-gray-700">Vaccination Time</label>
                            <input type="time" 
                                   name="vaccination_time" 
                                   id="vaccination_time" 
                                   value="{{ old('vaccination_time', $vaccination->vaccination_time) }}"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <div>
                            <label for="next_dose_date" class="block text-sm font-medium text-gray-700">Next Dose Date</label>
                            <input type="date" 
                                   name="next_dose_date" 
                                   id="next_dose_date" 
                                   value="{{ old('next_dose_date', $vaccination->next_dose_date) }}"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                    
                    <div class="mt-6">
                        <label for="healthcare_provider" class="block text-sm font-medium text-gray-700">Healthcare Provider</label>
                        <input type="text" 
                               name="healthcare_provider" 
                               id="healthcare_provider" 
                               value="{{ old('healthcare_provider', $vaccination->healthcare_provider) }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <!-- Notes -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700">Notes / Observations</label>
                        <textarea name="notes" 
                                  id="notes" 
                                  rows="4"
                                  class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('notes', $vaccination->notes) }}</textarea>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="mt-8 pt-6 border-t border-gray-200 flex justify-end space-x-3">
                    <a href="{{ route('vaccinations.show', $vaccination) }}" 
                       class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-500 hover:bg-blue-600">
                        Update Vaccination Record
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>