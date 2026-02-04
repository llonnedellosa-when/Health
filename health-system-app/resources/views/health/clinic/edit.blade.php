{{-- resources/views/health/clinic/edit.blade.php --}}
@extends('layouts.health')

@section('title', 'Edit Clinic Visit')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-pencil"></i> Edit Clinic Visit</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('health.clinic.update', $visit->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Resident *</label>
                                <select name="resident_id" class="form-select" required disabled>
                                    <option value="{{ $visit->resident_id }}" selected>
                                        {{ $visit->resident->full_name }} ({{ $visit->resident->age ?? 'N/A' }} years)
                                    </option>
                                </select>
                                <input type="hidden" name="resident_id" value="{{ $visit->resident_id }}">
                                <small class="text-muted">Resident cannot be changed</small>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Visit Date *</label>
                                <input type="date" name="visit_date" class="form-control" 
                                       value="{{ old('visit_date', $visit->visit_date->format('Y-m-d')) }}" required>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Visit Time *</label>
                                <input type="time" name="visit_time" class="form-control" 
                                       value="{{ old('visit_time', $visit->visit_time) }}" required>
                            </div>
                        </div>
                    </div>
                    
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
                                            <option value="consultation" {{ old('visit_type', $visit->visit_type) == 'consultation' ? 'selected' : '' }}>Consultation</option>
                                            <option value="prenatal" {{ old('visit_type', $visit->visit_type) == 'prenatal' ? 'selected' : '' }}>Prenatal Check-up</option>
                                            <option value="immunization" {{ old('visit_type', $visit->visit_type) == 'immunization' ? 'selected' : '' }}>Immunization</option>
                                            <option value="family_planning" {{ old('visit_type', $visit->visit_type) == 'family_planning' ? 'selected' : '' }}>Family Planning</option>
                                            <option value="dental" {{ old('visit_type', $visit->visit_type) == 'dental' ? 'selected' : '' }}>Dental</option>
                                            <option value="tb_dots" {{ old('visit_type', $visit->visit_type) == 'tb_dots' ? 'selected' : '' }}>TB-DOTS</option>
                                            <option value="emergency" {{ old('visit_type', $visit->visit_type) == 'emergency' ? 'selected' : '' }}>Emergency</option>
                                            <option value="checkup" {{ old('visit_type', $visit->visit_type) == 'checkup' ? 'selected' : '' }}>Routine Check-up</option>
                                            <option value="vaccination" {{ old('visit_type', $visit->visit_type) == 'vaccination' ? 'selected' : '' }}>Vaccination</option>
                                            <option value="laboratory" {{ old('visit_type', $visit->visit_type) == 'laboratory' ? 'selected' : '' }}>Laboratory</option>
                                        </select>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Chief Complaint</label>
                                        <textarea name="chief_complaint" class="form-control" rows="3">{{ old('chief_complaint', $visit->chief_complaint) }}</textarea>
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
                                                       value="{{ old('bp_systolic', $visit->bp_systolic) }}" min="50" max="300">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">BP Diastolic</label>
                                                <input type="number" name="bp_diastolic" class="form-control" 
                                                       value="{{ old('bp_diastolic', $visit->bp_diastolic) }}" min="30" max="200">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Temperature (°C)</label>
                                                <input type="number" step="0.1" name="temperature" class="form-control" 
                                                       value="{{ old('temperature', $visit->temperature) }}" min="30" max="45">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Pulse Rate (bpm)</label>
                                                <input type="number" name="pulse_rate" class="form-control" 
                                                       value="{{ old('pulse_rate', $visit->pulse_rate) }}" min="30" max="200">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Weight (kg)</label>
                                                <input type="number" step="0.1" name="weight" class="form-control" 
                                                       value="{{ old('weight', $visit->weight) }}" min="1" max="300">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Height (cm)</label>
                                                <input type="number" step="0.1" name="height" class="form-control" 
                                                       value="{{ old('height', $visit->height) }}" min="30" max="250">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Respiratory Rate (bpm)</label>
                                        <input type="number" name="respiratory_rate" class="form-control" 
                                               value="{{ old('respiratory_rate', $visit->respiratory_rate) }}" min="10" max="60">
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
                                        <textarea name="assessment" class="form-control" rows="3">{{ old('assessment', $visit->assessment) }}</textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Diagnosis</label>
                                        <textarea name="diagnosis" class="form-control" rows="3">{{ old('diagnosis', $visit->diagnosis) }}</textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Treatment</label>
                                        <textarea name="treatment" class="form-control" rows="3">{{ old('treatment', $visit->treatment) }}</textarea>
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
                                        @if($visit->medications_given && !empty($visit->medications_given))
                                            @foreach($visit->medications_given as $index => $medication)
                                            <div class="medication-item mb-2">
                                                <div class="row">
                                                    <div class="col-md-5">
                                                        <input type="text" name="medications_given[{{ $index }}][name]" 
                                                               class="form-control" placeholder="Medication name"
                                                               value="{{ $medication['name'] ?? '' }}">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <input type="text" name="medications_given[{{ $index }}][dosage]" 
                                                               class="form-control" placeholder="Dosage"
                                                               value="{{ $medication['dosage'] ?? '' }}">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <input type="text" name="medications_given[{{ $index }}][frequency]" 
                                                               class="form-control" placeholder="Frequency"
                                                               value="{{ $medication['frequency'] ?? '' }}">
                                                    </div>
                                                    <div class="col-md-1">
                                                        <button type="button" class="btn btn-danger btn-sm remove-medication">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        @else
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
                                        @endif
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
                                    <h6 class="mb-0">Services & Follow-up</h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label">Services Availed</label>
                                        <div class="row">
                                            @php
                                                $services = ['consultation', 'medicine', 'laboratory', 'vaccination', 'dental', 'other'];
                                                $selectedServices = $visit->services_availed ?? [];
                                            @endphp
                                            @foreach($services as $service)
                                            <div class="col-md-6">
                                                <div class="form-check">
                                                    <input type="checkbox" name="services_availed[]" 
                                                           value="{{ $service }}" class="form-check-input"
                                                           {{ in_array($service, $selectedServices) ? 'checked' : '' }}>
                                                    <label class="form-check-label">
                                                        {{ ucfirst(str_replace('_', ' ', $service)) }}
                                                    </label>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input type="checkbox" name="needs_followup" class="form-check-input" 
                                                   id="needs_followup" value="1" 
                                                   {{ old('needs_followup', $visit->needs_followup) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="needs_followup">Needs Follow-up</label>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3" id="followup_date_field" 
                                         style="{{ $visit->needs_followup ? '' : 'display: none;' }}">
                                        <label class="form-label">Follow-up Date</label>
                                        <input type="date" name="followup_date" class="form-control" 
                                               value="{{ old('followup_date', $visit->followup_date?->format('Y-m-d')) }}">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Remarks</label>
                                        <textarea name="remarks" class="form-control" rows="3">{{ old('remarks', $visit->remarks) }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-end">
                        <a href="{{ route('health.clinic.visits') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Clinic Visit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let medicationCount = {{ $visit->medications_given ? count($visit->medications_given) : 1 }};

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
</script>
@endpush
@endsection