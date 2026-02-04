<x-layouts.app>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Edit Resident</h1>
                        <p class="text-gray-600">Update resident information</p>
                    </div>
                    <div>
                        <a href="{{ route('residents.show', $resident) }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-600">
                            View Details
                        </a>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form action="{{ route('residents.update', $resident) }}" method="POST" class="p-6">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Personal Information -->
                        <div class="space-y-4">
                            <h3 class="text-lg font-medium text-gray-900">Personal Information</h3>
                            
                            <div>
                                <label for="first_name" class="block text-sm font-medium text-gray-700">First Name *</label>
                                <input type="text" 
                                       name="first_name" 
                                       id="first_name" 
                                       value="{{ old('first_name', $resident->first_name) }}"
                                       required
                                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            
                            <div>
                                <label for="last_name" class="block text-sm font-medium text-gray-700">Last Name *</label>
                                <input type="text" 
                                       name="last_name" 
                                       id="last_name" 
                                       value="{{ old('last_name', $resident->last_name) }}"
                                       required
                                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            
                            <div>
                                <label for="date_of_birth" class="block text-sm font-medium text-gray-700">Date of Birth *</label>
                                <input type="date" 
                                       name="date_of_birth" 
                                       id="date_of_birth" 
                                       value="{{ old('date_of_birth', $resident->date_of_birth) }}"
                                       required
                                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Gender *</label>
                                <div class="mt-2 space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="gender" value="male" {{ (old('gender', $resident->gender) == 'male') ? 'checked' : '' }} required class="text-blue-600">
                                        <span class="ml-2">Male</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="gender" value="female" {{ (old('gender', $resident->gender) == 'female') ? 'checked' : '' }} class="text-blue-600">
                                        <span class="ml-2">Female</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Contact & Status -->
                        <div class="space-y-4">
                            <h3 class="text-lg font-medium text-gray-900">Contact & Status</h3>
                            
                            <div>
                                <label for="contact_number" class="block text-sm font-medium text-gray-700">Contact Number *</label>
                                <input type="tel" 
                                       name="contact_number" 
                                       id="contact_number" 
                                       value="{{ old('contact_number', $resident->contact_number) }}"
                                       required
                                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            
                            <div>
                                <label for="address" class="block text-sm font-medium text-gray-700">Address *</label>
                                <textarea name="address" 
                                          id="address" 
                                          rows="3"
                                          required
                                          class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('address', $resident->address) }}</textarea>
                            </div>
                            
                            <div>
                                <label for="civil_status" class="block text-sm font-medium text-gray-700">Civil Status *</label>
                                <select name="civil_status" 
                                        id="civil_status" 
                                        required
                                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                    <option value="single" {{ (old('civil_status', $resident->civil_status) == 'single') ? 'selected' : '' }}>Single</option>
                                    <option value="married" {{ (old('civil_status', $resident->civil_status) == 'married') ? 'selected' : '' }}>Married</option>
                                    <option value="widowed" {{ (old('civil_status', $resident->civil_status) == 'widowed') ? 'selected' : '' }}>Widowed</option>
                                    <option value="separated" {{ (old('civil_status', $resident->civil_status) == 'separated') ? 'selected' : '' }}>Separated</option>
                                </select>
                            </div>
                            
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700">Status *</label>
                                <select name="status" 
                                        id="status" 
                                        required
                                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                    <option value="active" {{ (old('status', $resident->status) == 'active') ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ (old('status', $resident->status) == 'inactive') ? 'selected' : '' }}>Inactive</option>
                                    <option value="deceased" {{ (old('status', $resident->status) == 'deceased') ? 'selected' : '' }}>Deceased</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Information -->
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label for="occupation" class="block text-sm font-medium text-gray-700">Occupation</label>
                                <input type="text" 
                                       name="occupation" 
                                       id="occupation" 
                                       value="{{ old('occupation', $resident->occupation) }}"
                                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            
                            <div class="md:col-span-2">
                                <label for="medical_history" class="block text-sm font-medium text-gray-700">Medical History</label>
                                <textarea name="medical_history" 
                                          id="medical_history" 
                                          rows="3"
                                          class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('medical_history', $resident->medical_history) }}</textarea>
                            </div>
                            
                            <div class="md:col-span-3">
                                <label for="allergies" class="block text-sm font-medium text-gray-700">Allergies</label>
                                <textarea name="allergies" 
                                          id="allergies" 
                                          rows="3"
                                          class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('allergies', $resident->allergies) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="mt-8 pt-6 border-t border-gray-200 flex justify-end space-x-3">
                        <a href="{{ route('residents.show', $resident) }}" 
                           class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-500 hover:bg-blue-600">
                            Update Resident
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>