{{-- resources/views/health/clinic/show.blade.php --}}
@extends('layouts.health')

@section('title', 'Clinic Visit Details')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h4>
            <i class="bi bi-clipboard-check"></i> Clinic Visit Details
            <small class="text-muted">#{{ $visit->id }}</small>
        </h4>
    </div>
    <div class="col-md-4 text-end">
        <div class="btn-group">
            <a href="{{ route('health.clinic.visits') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
            <a href="{{ route('health.clinic.edit', $visit->id) }}" class="btn btn-primary">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <button type="button" class="btn btn-danger" onclick="confirmDelete({{ $visit->id }})">
                <i class="bi bi-trash"></i> Delete
            </button>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Visit Information</h6>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <th>Date:</th>
                        <td>{{ $visit->visit_date->format('F d, Y') }}</td>
                    </tr>
                    <tr>
                        <th>Time:</th>
                        <td>{{ $visit->visit_time }}</td>
                    </tr>
                    <tr>
                        <th>Type:</th>
                        <td>
                            <span class="badge bg-info">
                                {{ ucfirst(str_replace('_', ' ', $visit->visit_type)) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Attended By:</th>
                        <td>{{ $visit->attendedBy->name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Follow-up:</th>
                        <td>
                            @if($visit->needs_followup)
                                <span class="badge bg-warning">
                                    {{ $visit->followup_date?->format('M d, Y') ?? 'Scheduled' }}
                                </span>
                            @else
                                <span class="badge bg-success">Completed</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="mb-0">Patient Information</h6>
            </div>
            <div class="card-body">
                <h5>{{ $visit->resident->full_name }}</h5>
                <table class="table table-sm">
                    <tr>
                        <th>Age:</th>
                        <td>{{ $visit->resident->age ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Gender:</th>
                        <td>{{ ucfirst($visit->resident->gender) }}</td>
                    </tr>
                    <tr>
                        <th>Blood Type:</th>
                        <td>
                            @if($visit->resident->healthProfile?->blood_type)
                                <span class="badge bg-info">{{ $visit->resident->healthProfile->blood_type }}</span>
                            @else
                                <span class="text-muted">Not recorded</span>
                            @endif
                        </td>
                    </tr>
                </table>
                <a href="{{ route('health.residents.show', $visit->resident_id) }}" 
                   class="btn btn-sm btn-outline-primary w-100">
                    <i class="bi bi-person"></i> View Full Profile
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Medical Assessment</h6>
            </div>
            <div class="card-body">
                @if($visit->chief_complaint)
                <div class="mb-4">
                    <h6>Chief Complaint:</h6>
                    <p class="mb-0">{{ $visit->chief_complaint }}</p>
                </div>
                @endif
                
                <!-- Vital Signs -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <h6>Vital Signs:</h6>
                    </div>
                    @if($visit->bp_systolic && $visit->bp_diastolic)
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded">
                            <div class="h4 mb-0">{{ $visit->bp_systolic }}/{{ $visit->bp_diastolic }}</div>
                            <small class="text-muted">Blood Pressure</small>
                        </div>
                    </div>
                    @endif
                    
                    @if($visit->temperature)
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded">
                            <div class="h4 mb-0">{{ $visit->temperature }}°C</div>
                            <small class="text-muted">Temperature</small>
                        </div>
                    </div>
                    @endif
                    
                    @if($visit->pulse_rate)
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded">
                            <div class="h4 mb-0">{{ $visit->pulse_rate }} bpm</div>
                            <small class="text-muted">Pulse Rate</small>
                        </div>
                    </div>
                    @endif
                    
                    @if($visit->weight || $visit->height)
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded">
                            <div class="h4 mb-0">
                                @if($visit->weight && $visit->height)
                                    {{ $visit->weight }}kg / {{ $visit->height }}cm
                                @elseif($visit->weight)
                                    {{ $visit->weight }}kg
                                @else
                                    {{ $visit->height }}cm
                                @endif
                            </div>
                            <small class="text-muted">Weight / Height</small>
                        </div>
                    </div>
                    @endif
                </div>
                
                @if($visit->assessment)
                <div class="mb-4">
                    <h6>Assessment:</h6>
                    <p class="mb-0">{{ $visit->assessment }}</p>
                </div>
                @endif
                
                @if($visit->diagnosis)
                <div class="mb-4">
                    <h6>Diagnosis:</h6>
                    <p class="mb-0">{{ $visit->diagnosis }}</p>
                </div>
                @endif
                
                @if($visit->treatment)
                <div class="mb-4">
                    <h6>Treatment:</h6>
                    <p class="mb-0">{{ $visit->treatment }}</p>
                </div>
                @endif
                
                @if($visit->medications_given && !empty($visit->medications_given))
                <div class="mb-4">
                    <h6>Medications Given:</h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Medication</th>
                                    <th>Dosage</th>
                                    <th>Frequency</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($visit->medications_given as $medication)
                                <tr>
                                    <td>{{ $medication['name'] ?? 'N/A' }}</td>
                                    <td>{{ $medication['dosage'] ?? 'N/A' }}</td>
                                    <td>{{ $medication['frequency'] ?? 'N/A' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
                
                @if($visit->services_availed && !empty($visit->services_availed))
                <div class="mb-4">
                    <h6>Services Availed:</h6>
                    <div>
                        @foreach($visit->services_availed as $service)
                            <span class="badge bg-info me-1">{{ $service }}</span>
                        @endforeach
                    </div>
                </div>
                @endif
                
                @if($visit->remarks)
                <div class="mb-4">
                    <h6>Remarks:</h6>
                    <p class="mb-0">{{ $visit->remarks }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<form id="delete-form-{{ $visit->id }}" 
      action="{{ route('health.clinic.destroy', $visit->id) }}" 
      method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

@push('scripts')
<script>
function confirmDelete(id) {
    if (confirm('Are you sure you want to delete this clinic visit? This action cannot be undone.')) {
        document.getElementById('delete-form-' + id).submit();
    }
}
</script>
@endpush
@endsection