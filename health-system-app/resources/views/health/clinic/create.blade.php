{{-- resources/views/health/clinic/create.blade.php --}}
@extends('layouts.health')

@section('title', 'Record Clinic Visit')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-clipboard-plus"></i> Record New Clinic Visit</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('health.clinic.store') }}" method="POST">
                    @csrf
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Select Resident *</label>
                                <select name="resident_id" class="form-select" required 
                                        id="residentSelect" {{ $selectedResident ? 'disabled' : '' }}>
                                    <option value="">Select a resident...</option>
                                    @foreach($residents as $resident)
                                        <option value="{{ $resident->id }}" 
                                                {{ old('resident_id', $selectedResident?->id) == $resident->id ? 'selected' : '' }}>
                                            {{ $resident->full_name }} ({{ $resident->age ?? 'N/A' }} years)
                                        </option>
                                    @endforeach
                                </select>
                                @if($selectedResident)
                                    <input type="hidden" name="resident_id" value="{{ $selectedResident->id }}">
                                    <small class="text-muted">Viewing health profile for: {{ $selectedResident->full_name }}</small>
                                @endif
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Visit Date *</label>
                                <input type="date" name="visit_date" class="form-control" 
                                       value="{{ old('visit_date', date('Y-m-d')) }}" required>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Visit Time *</label>
                                <input type="time" name="visit_time" class="form-control" 
                                       value="{{ old('visit_time', date('H:i')) }}" required>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Patient Information Preview -->
                    @if($selectedResident && $selectedResident->healthProfile)
                    <div class="alert alert-info mb-4">
                        <div class="row">
                            <div class="col-md-4">
                                <strong>Blood Type:</strong> {{ $selectedResident->healthProfile->blood_type ?? 'Not recorded' }}
                            </div>
                            <div class="col-md-4">
                                <strong>Allergies:</strong> 
                                @if(!empty($selectedResident->healthProfile->allergies))
                                    {{ implode(', ', $selectedResident->healthProfile->allergies) }}
                                @else
                                    None recorded
                                @endif
                            </div>
                            <div class="col-md-4">
                                <strong>Chronic Conditions:</strong> 
                                @if(!empty($selectedResident->healthProfile->chronic_conditions))
                                    {{ implode(', ', $selectedResident->healthProfile->chronic_conditions) }}
                                @else
                                    None recorded
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h6 class="mb-0">Visit Information</h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label">Visit Type *</label>
                                        <select name="visit_type" class="form-select" required>
                                            <option value="">Select type...</option>
                                            <option value="consultation" {{ old('visit_type') == 'consultation' ? 'selected' : '' }}>Consultation</option>
                                            <option value="prenatal" {{ old('visit_type') == 'prenatal' ? 'selected' : '' }}>Prenatal Check-up</option>
                                            <option value="immunization" {{ old('visit_type') == 'immunization' ? 'selected' : '' }}>Immunization</option>
                                            <option value="family_planning" {{ old('visit_type') == 'family_planning' ? 'selected' : '' }}>Family Planning</option>
                                            <option value="dental" {{ old('visit_type') == 'dental' ? 'selected' : '' }}>Dental</option>
                                            <option value="tb_dots" {{ old('visit_type') == 'tb_dots' ? 'selected' : '' }}>TB-DOTS</option>
                                            <option value="emergency" {{ old('visit_type') == 'emergency' ? 'selected' : '' }}>Emergency</option>
                                            <option value="checkup" {{ old('visit_type') == 'checkup' ? 'selected' : '' }}>Routine Check-up</option>
                                            <option value="vaccination" {{ old('visit_type') == 'vaccination' ? 'selected' : '' }}>Vaccination</option>
                                            <option value="laboratory" {{ old('visit_type') == 'laboratory' ? 'selected' : '' }}>Laboratory</option>
                                        </select>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Chief Complaint</label>
                                        <textarea name="chief_complaint" class="form-control" rows="3" 
                                                  placeholder="Enter chief complaint or reason for visit...">{{ old('chief_complaint') }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h6 class="mb-0">Vital Signs</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">BP Systolic</label>
                                                <input type="number" name="bp_systolic" class="form-control" 
                                                       value="{{ old('bp_systolic') }}" min="50" max="300">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">BP Diastolic</label>
                                                <input type="number" name="bp_diastolic" class="form-control" 
                                                       value="{{ old('bp_diastolic') }}" min="30" max="200">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Temperature (°C)</label>
                                                <input type="number" step="0.1" name="temperature" class="form-control" 
                                                       value="{{ old('temperature') }}" min="30" max="45">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Pulse Rate (bpm)</label>
                                                <input type="number" name="pulse_rate" class="form-control" 
                                                       value="{{ old('pulse_rate') }}" min="30" max="200">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Weight (kg)</label>
                                                <input type="number" step="0.1" name="weight" class="form-control" 
                                                       value="{{ old('weight') }}" min="1" max="300">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Height (cm)</label>
                                                <input type="number" step="0.1" name="height" class="form-control" 
                                                       value="{{ old('height') }}" min="30" max="250">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Respiratory Rate (bpm)</label>
                                        <input type="number" name="respiratory_rate" class="form-control" 
                                               value="{{ old('respiratory_rate') }}" min="10" max="60">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h6 class="mb-0">Assessment & Treatment</h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label">Assessment</label>
                                        <textarea name="assessment" class="form-control" rows="3">{{ old('assessment') }}</textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Diagnosis</label>
                                        <textarea name="diagnosis" class="form-control" rows="3">{{ old('diagnosis') }}</textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Treatment</label>
                                        <textarea name="treatment" class="form-control" rows="3">{{ old('treatment') }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h6 class="mb-0">Medications Given</h6>
                                </div>
                                <div class="card-body">
                                    <div id="medications-container">
                                        <div class="medication-item mb-2">
                                            <div class="row">
                                                <div class="col-md-5">
                                                    <input type="text" name="medications_given[0][name]" 
                                                           class="form-control" placeholder="Medication name">
                                                </div>
                                                <div class="col-md-3">
                                                    <input type="text" name="medications_given[0][dosage]" 
                                                           class="form-control" placeholder="Dosage">
                                                </div>
                                                <div class="col-md-3">
                                                    <input type="text" name="medications_given[0][frequency]" 
                                                           class="form-control" placeholder="Frequency">
                                                </div>
                                                <div class="col-md-1">
                                                    <button type="button" class="btn btn-danger btn-sm remove-medication">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-success" id="add-medication">
                                        <i class="bi bi-plus"></i> Add Medication
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h6 class="mb-0">Services Availed & Follow-up</h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label">Services Availed</label>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-check">
                                                    <input type="checkbox" name="services_availed[]" value="consultation" class="form-check-input">
                                                    <label class="form-check-label">Consultation</label>
                                                </div>
                                                <div class="form-check">
                                                    <input type="checkbox" name="services_availed[]" value="medicine" class="form-check-input">
                                                    <label class="form-check-label">Free Medicine</label>
                                                </div>
                                                <div class="form-check">
                                                    <input type="checkbox" name="services_availed[]" value="laboratory" class="form-check-input">
                                                    <label class="form-check-label">Laboratory Test</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-check">
                                                    <input type="checkbox" name="services_availed[]" value="vaccination" class="form-check-input">
                                                    <label class="form-check-label">Vaccination</label>
                                                </div>
                                                <div class="form-check">
                                                    <input type="checkbox" name="services_availed[]" value="dental" class="form-check-input">
                                                    <label class="form-check-label">Dental Service</label>
                                                </div>
                                                <div class="form-check">
                                                    <input type="checkbox" name="services_availed[]" value="other" class="form-check-input">
                                                    <label class="form-check-label">Other</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input type="checkbox" name="needs_followup" class="form-check-input" 
                                                   id="needs_followup" value="1" {{ old('needs_followup') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="needs_followup">Needs Follow-up</label>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3" id="followup_date_field" 
                                         style="{{ old('needs_followup') ? '' : 'display: none;' }}">
                                        <label class="form-label">Follow-up Date</label>
                                        <input type="date" name="followup_date" class="form-control" 
                                               value="{{ old('followup_date') }}">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Remarks</label>
                                        <textarea name="remarks" class="form-control" rows="3">{{ old('remarks') }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-end">
                        <a href="{{ route('health.clinic.visits') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Save Clinic Visit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let medicationCount = 1;

// Add medication row
document.getElementById('add-medication').addEventListener('click', function() {
    const container = document.getElementById('medications-container');
    const newRow = document.createElement('div');
    newRow.className = 'medication-item mb-2';
    newRow.innerHTML = `
        <div class="row">
            <div class="col-md-5">
                <input type="text" name="medications_given[${medicationCount}][name]" 
                       class="form-control" placeholder="Medication name">
            </div>
            <div class="col-md-3">
                <input type="text" name="medications_given[${medicationCount}][dosage]" 
                       class="form-control" placeholder="Dosage">
            </div>
            <div class="col-md-3">
                <input type="text" name="medications_given[${medicationCount}][frequency]" 
                       class="form-control" placeholder="Frequency">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-danger btn-sm remove-medication">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>
    `;
    container.appendChild(newRow);
    medicationCount++;
});

// Remove medication row
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-medication') || 
        e.target.closest('.remove-medication')) {
        const button = e.target.classList.contains('remove-medication') ? e.target : e.target.closest('.remove-medication');
        button.closest('.medication-item').remove();
    }
});

// Show/hide follow-up date field
document.getElementById('needs_followup').addEventListener('change', function() {
    document.getElementById('followup_date_field').style.display = this.checked ? 'block' : 'none';
});

// Auto-fill follow-up date (default: 1 week from visit date)
document.querySelector('input[name="visit_date"]').addEventListener('change', function() {
    if (this.value) {
        const visitDate = new Date(this.value);
        const followupDate = new Date(visitDate);
        followupDate.setDate(followupDate.getDate() + 7);
        const followupInput = document.querySelector('input[name="followup_date"]');
        if (followupInput && !followupInput.value) {
            followupInput.value = followupDate.toISOString().split('T')[0];
        }
    }
});
</script>
@endpush
@endsection