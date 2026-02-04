{{-- resources/views/health/residents/show.blade.php --}}
@extends('layouts.health')

@section('title', $resident->full_name . ' - Health Profile')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center">
            <h4>
                <i class="bi bi-person-circle"></i> {{ $resident->full_name }}
                <small class="text-muted">Health Profile</small>
            </h4>
            <a href="{{ route('health.clinic.create', $resident->id) }}" 
               class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Record Clinic Visit
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Personal Information -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-info-circle"></i> Personal Information</h6>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <th>Age:</th>
                        <td>{{ $resident->age ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Gender:</th>
                        <td>{{ ucfirst($resident->gender) }}</td>
                    </tr>
                    <tr>
                        <th>Birthdate:</th>
                        <td>{{ $resident->birthdate ? $resident->birthdate->format('F d, Y') : 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Address:</th>
                        <td>{{ $resident->address ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Contact:</th>
                        <td>{{ $resident->contact_number ?? 'N/A' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Health Profile -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-heart-pulse"></i> Health Profile</h6>
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" 
                        data-bs-target="#editHealthProfileModal">
                    <i class="bi bi-pencil"></i> Edit
                </button>
            </div>
            <div class="card-body">
                @if($resident->healthProfile)
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <th>Blood Type:</th>
                                <td>
                                    @if($resident->healthProfile->blood_type)
                                        <span class="badge bg-info">{{ $resident->healthProfile->blood_type }}</span>
                                    @else
                                        <span class="text-muted">Not recorded</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Height:</th>
                                <td>{{ $resident->healthProfile->height ? $resident->healthProfile->height . ' cm' : 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Weight:</th>
                                <td>{{ $resident->healthProfile->weight ? $resident->healthProfile->weight . ' kg' : 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>BMI:</th>
                                <td>
                                    @if($resident->healthProfile->bmi)
                                        {{ number_format($resident->healthProfile->bmi, 1) }}
                                        <span class="badge bg-{{ $resident->healthProfile->getBMICategory() == 'Normal' ? 'success' : 'warning' }}">
                                            {{ $resident->healthProfile->getBMICategory() }}
                                        </span>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Pregnancy Status:</th>
                                <td>
                                    @if($resident->healthProfile->is_pregnant)
                                        <span class="badge bg-danger">Pregnant (Week {{ $resident->healthProfile->pregnancy_week }})</span>
                                    @else
                                        <span class="text-muted">Not pregnant</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <th>Smoker:</th>
                                <td>
                                    @if($resident->healthProfile->is_smoker)
                                        <span class="badge bg-danger">Yes</span>
                                    @else
                                        <span class="badge bg-success">No</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Drinker:</th>
                                <td>
                                    @if($resident->healthProfile->is_drinker)
                                        <span class="badge bg-warning">Yes</span>
                                    @else
                                        <span class="badge bg-success">No</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>PhilHealth:</th>
                                <td>{{ $resident->healthProfile->philhealth_number ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Emergency Contact:</th>
                                <td>{{ $resident->healthProfile->emergency_contact ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Emergency Phone:</th>
                                <td>{{ $resident->healthProfile->emergency_phone ?? 'N/A' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Allergies -->
                @if(!empty($resident->healthProfile->allergies))
                <div class="mt-3">
                    <h6>Allergies:</h6>
                    <div>
                        @foreach($resident->healthProfile->allergies as $allergy)
                            <span class="badge bg-danger me-1">{{ $allergy }}</span>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Chronic Conditions -->
                @if(!empty($resident->healthProfile->chronic_conditions))
                <div class="mt-3">
                    <h6>Chronic Conditions:</h6>
                    <div>
                        @foreach($resident->healthProfile->chronic_conditions as $condition)
                            <span class="badge bg-warning me-1">{{ $condition }}</span>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Current Medications -->
                @if(!empty($resident->healthProfile->medications))
                <div class="mt-3">
                    <h6>Current Medications:</h6>
                    <div>
                        @foreach($resident->healthProfile->medications as $medication)
                            <span class="badge bg-info me-1">{{ $medication }}</span>
                        @endforeach
                    </div>
                </div>
                @endif

                @else
                <div class="text-center py-4">
                    <p class="text-muted">No health profile recorded yet.</p>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" 
                            data-bs-target="#editHealthProfileModal">
                        <i class="bi bi-plus-circle"></i> Create Health Profile
                    </button>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Recent Clinic Visits -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-clipboard-check"></i> Recent Clinic Visits</h6>
            </div>
            <div class="card-body">
                @if($resident->clinicVisits && $resident->clinicVisits->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Complaint</th>
                                <th>Diagnosis</th>
                                <th>Treatment</th>
                                <th>Follow-up</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($resident->clinicVisits as $visit)
                            <tr>
                                <td>{{ $visit->visit_date->format('M d, Y') }}</td>
                                <td>
                                    <span class="badge bg-info">{{ ucfirst($visit->visit_type) }}</span>
                                </td>
                                <td>{{ Str::limit($visit->chief_complaint, 30) }}</td>
                                <td>{{ Str::limit($visit->diagnosis, 30) }}</td>
                                <td>{{ Str::limit($visit->treatment, 30) }}</td>
                                <td>
                                    @if($visit->needs_followup)
                                        <span class="badge bg-warning">
                                            {{ $visit->followup_date?->format('M d, Y') ?? 'Scheduled' }}
                                        </span>
                                    @else
                                        <span class="badge bg-success">Completed</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('health.clinic.show', $visit->id) }}" 
                                       class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-center text-muted py-3">No clinic visits recorded.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Vaccination History -->
@if($resident->vaccinations && $resident->vaccinations->count() > 0)
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-shield-check"></i> Vaccination History</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Vaccine</th>
                                <th>Dose</th>
                                <th>Date</th>
                                <th>Brand</th>
                                <th>Batch No.</th>
                                <th>Administered By</th>
                                <th>Next Due</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($resident->vaccinations as $vaccination)
                            <tr>
                                <td><strong>{{ $vaccination->vaccine_type }}</strong></td>
                                <td>
                                    <span class="badge bg-info">{{ $vaccination->dose_number }}</span>
                                </td>
                                <td>{{ $vaccination->vaccination_date->format('M d, Y') }}</td>
                                <td>{{ $vaccination->vaccine_brand ?? 'N/A' }}</td>
                                <td>{{ $vaccination->batch_number ?? 'N/A' }}</td>
                                <td>{{ $vaccination->administered_by ?? 'N/A' }}</td>
                                <td>
                                    @if($vaccination->next_due_date)
                                        <span class="badge bg-warning">
                                            {{ $vaccination->next_due_date->format('M d, Y') }}
                                        </span>
                                    @else
                                        <span class="badge bg-success">Complete</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Edit Health Profile Modal -->
<div class="modal fade" id="editHealthProfileModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Health Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('health.residents.health-profile.update', $resident->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Blood Type</label>
                                <select name="blood_type" class="form-select">
                                    <option value="">Select Blood Type</option>
                                    <option value="A+" {{ old('blood_type', $resident->healthProfile?->blood_type) == 'A+' ? 'selected' : '' }}>A+</option>
                                    <option value="A-" {{ old('blood_type', $resident->healthProfile?->blood_type) == 'A-' ? 'selected' : '' }}>A-</option>
                                    <option value="B+" {{ old('blood_type', $resident->healthProfile?->blood_type) == 'B+' ? 'selected' : '' }}>B+</option>
                                    <option value="B-" {{ old('blood_type', $resident->healthProfile?->blood_type) == 'B-' ? 'selected' : '' }}>B-</option>
                                    <option value="AB+" {{ old('blood_type', $resident->healthProfile?->blood_type) == 'AB+' ? 'selected' : '' }}>AB+</option>
                                    <option value="AB-" {{ old('blood_type', $resident->healthProfile?->blood_type) == 'AB-' ? 'selected' : '' }}>AB-</option>
                                    <option value="O+" {{ old('blood_type', $resident->healthProfile?->blood_type) == 'O+' ? 'selected' : '' }}>O+</option>
                                    <option value="O-" {{ old('blood_type', $resident->healthProfile?->blood_type) == 'O-' ? 'selected' : '' }}>O-</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Height (cm)</label>
                                <input type="number" step="0.1" name="height" class="form-control" 
                                       value="{{ old('height', $resident->healthProfile?->height) }}">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Weight (kg)</label>
                                <input type="number" step="0.1" name="weight" class="form-control" 
                                       value="{{ old('weight', $resident->healthProfile?->weight) }}">
                            </div>
                            
                            <div class="mb-3">
                                <div class="form-check">
                                    <input type="checkbox" name="is_pregnant" class="form-check-input" 
                                           id="is_pregnant" value="1" 
                                           {{ old('is_pregnant', $resident->healthProfile?->is_pregnant) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_pregnant">Pregnant</label>
                                </div>
                            </div>
                            
                            <div class="mb-3" id="pregnancy_week_field" 
                                 style="{{ old('is_pregnant', $resident->healthProfile?->is_pregnant) ? '' : 'display: none;' }}">
                                <label class="form-label">Pregnancy Week</label>
                                <input type="number" name="pregnancy_week" class="form-control" 
                                       value="{{ old('pregnancy_week', $resident->healthProfile?->pregnancy_week) }}" 
                                       min="1" max="42">
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-check">
                                    <input type="checkbox" name="is_smoker" class="form-check-input" 
                                           id="is_smoker" value="1" 
                                           {{ old('is_smoker', $resident->healthProfile?->is_smoker) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_smoker">Smoker</label>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <div class="form-check">
                                    <input type="checkbox" name="is_drinker" class="form-check-input" 
                                           id="is_drinker" value="1" 
                                           {{ old('is_drinker', $resident->healthProfile?->is_drinker) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_drinker">Drinker</label>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">PhilHealth Number</label>
                                <input type="text" name="philhealth_number" class="form-control" 
                                       value="{{ old('philhealth_number', $resident->healthProfile?->philhealth_number) }}">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Emergency Contact Person</label>
                                <input type="text" name="emergency_contact" class="form-control" 
                                       value="{{ old('emergency_contact', $resident->healthProfile?->emergency_contact) }}">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Emergency Phone Number</label>
                                <input type="text" name="emergency_phone" class="form-control" 
                                       value="{{ old('emergency_phone', $resident->healthProfile?->emergency_phone) }}">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Allergies (separate with commas)</label>
                        <input type="text" name="allergies" class="form-control" 
                               value="{{ old('allergies', $resident->healthProfile ? implode(', ', $resident->healthProfile->allergies ?? []) : '') }}" 
                               placeholder="e.g., Penicillin, Peanuts, Dust">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Chronic Conditions (separate with commas)</label>
                        <input type="text" name="chronic_conditions" class="form-control" 
                               value="{{ old('chronic_conditions', $resident->healthProfile ? implode(', ', $resident->healthProfile->chronic_conditions ?? []) : '') }}" 
                               placeholder="e.g., Hypertension, Diabetes, Asthma">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Current Medications (separate with commas)</label>
                        <input type="text" name="medications" class="form-control" 
                               value="{{ old('medications', $resident->healthProfile ? implode(', ', $resident->healthProfile->medications ?? []) : '') }}" 
                               placeholder="e.g., Losartan 50mg, Metformin 500mg">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Medical History Notes</label>
                        <textarea name="medical_history_notes" class="form-control" rows="3">{{ old('medical_history_notes', $resident->healthProfile?->medical_history_notes) }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Show/hide pregnancy week field
    document.getElementById('is_pregnant').addEventListener('change', function() {
        document.getElementById('pregnancy_week_field').style.display = this.checked ? 'block' : 'none';
    });
</script>
@endpush
@endsection