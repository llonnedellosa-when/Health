<x-layouts.app>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Resident Details</h1>
                        <p class="text-gray-600">View resident information</p>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('residents.index') }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-600">
                            Back to List
                        </a>
                        <a href="{{ route('residents.edit', $resident) }}" 
                           class="inline-flex items-center px-4 py-2 bg-green-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-600">
                            Edit
                        </a>
                    </div>
                </div>
            </div>

            <!-- Resident Details -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Basic Info -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Personal Information</h3>
                            <dl class="space-y-3">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Resident ID</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $resident->resident_id }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Full Name</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $resident->first_name }} {{ $resident->last_name }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Date of Birth</dt>
                                    <dd class="mt-1 text-sm text-gray-900">
                                        {{ \Carbon\Carbon::parse($resident->date_of_birth)->format('F d, Y') }}
                                        ({{ $age }} years old)
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Gender</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ ucfirst($resident->gender) }}</dd>
                                </div>
                            </dl>
                        </div>

                        <div>
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Contact Information</h3>
                            <dl class="space-y-3">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Contact Number</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $resident->contact_number }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Address</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $resident->address }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Civil Status</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ ucfirst($resident->civil_status) }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Occupation</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $resident->occupation ?? 'Not specified' }}</dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <!-- Medical Information -->
                    <div class="border-t border-gray-200 pt-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Medical Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h4 class="text-sm font-medium text-gray-700 mb-2">Medical History</h4>
                                <p class="text-sm text-gray-900 bg-gray-50 p-3 rounded">
                                    {{ $resident->medical_history ?? 'No medical history recorded.' }}
                                </p>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-700 mb-2">Allergies</h4>
                                <p class="text-sm text-gray-900 bg-gray-50 p-3 rounded">
                                    {{ $resident->allergies ?? 'No allergies recorded.' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Status & Timestamps -->
                    <div class="border-t border-gray-200 pt-6 mt-6">
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full 
                                    {{ $resident->status == 'active' ? 'bg-green-100 text-green-800' : 
                                       ($resident->status == 'inactive' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    {{ ucfirst($resident->status) }}
                                </span>
                            </div>
                            <div class="text-sm text-gray-500">
                                Created: {{ $resident->created_at->format('M d, Y h:i A') }}
                                @if($resident->updated_at != $resident->created_at)
                                    <br>Updated: {{ $resident->updated_at->format('M d, Y h:i A') }}
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>