{{-- resources/views/health/programs/show.blade.php --}}
@extends('layouts.health')

@section('title', $program->program_name . ' - Program Details')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h4>
            <i class="bi bi-clipboard-data"></i> {{ $program->program_name }}
            <small class="text-muted">Program Details</small>
        </h4>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('health.programs.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Programs
        </a>
    </div>
</div>

<!-- Program Information -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Program Information</h6>
                <span class="badge bg-{{ $program->is_active ? 'success' : 'secondary' }}">
                    {{ $program->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <th>Program Code:</th>
                                <td>{{ $program->program_code }}</td>
                            </tr>
                            <tr>
                                <th>Program Type:</th>
                                <td>
                                    <span class="badge bg-info">
                                        {{ ucfirst(str_replace('_', ' ', $program->program_type)) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Start Date:</th>
                                <td>{{ $program->start_date->format('F d, Y') }}</td>
                            </tr>
                            <tr>
                                <th>End Date:</th>
                                <td>
                                    @if($program->end_date)
                                        {{ $program->end_date->format('F d, Y') }}
                                    @else
                                        <span class="text-muted">Ongoing</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <th>Total Participants:</th>
                                <td>{{ $program->participants->count() }}</td>
                            </tr>
                            <tr>
                                <th>Target Participants:</th>
                                <td>
                                    @if($program->target_participants)
                                        {{ $program->target_participants }}
                                    @else
                                        <span class="text-muted">Not specified</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Completion Rate:</th>
                                <td>
                                    <span class="badge bg-{{ $program->completion_rate >= 70 ? 'success' : ($program->completion_rate >= 40 ? 'warning' : 'danger') }}">
                                        {{ $program->completion_rate }}%
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Status Distribution:</th>
                                <td>
                                    @php
                                        $statusCounts = $program->participants->groupBy('status')->map->count();
                                    @endphp
                                    @foreach($statusCounts as $status => $count)
                                        <span class="badge bg-{{ $status == 'completed' ? 'success' : ($status == 'active' ? 'primary' : ($status == 'enrolled' ? 'info' : 'secondary')) }} me-1">
                                            {{ $status }}: {{ $count }}
                                        </span>
                                    @endforeach
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                @if($program->description)
                <div class="mt-3">
                    <h6>Description:</h6>
                    <p>{{ $program->description }}</p>
                </div>
                @endif
                
                @if($program->requirements && !empty(json_decode($program->requirements, true)))
                <div class="mt-3">
                    <h6>Requirements:</h6>
                    <ul>
                        @foreach(json_decode($program->requirements, true) as $requirement)
                            <li>{{ $requirement }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                
                @if($program->target_participants)
                <div class="mt-3">
                    <h6>Progress:</h6>
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar bg-success" role="progressbar" 
                             style="width: {{ min(100, ($program->participants->count() / $program->target_participants) * 100) }}%">
                            {{ $program->participants->count() }} of {{ $program->target_participants }}
                            ({{ round(($program->participants->count() / $program->target_participants) * 100, 1) }}%)
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Quick Statistics</h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <div class="display-4">{{ $program->participants->count() }}</div>
                    <small class="text-muted">Total Participants</small>
                </div>
                
                <div class="row text-center">
                    <div class="col-6">
                        <div class="h4 text-success">{{ $program->participants->where('status', 'completed')->count() }}</div>
                        <small class="text-muted">Completed</small>
                    </div>
                    <div class="col-6">
                        <div class="h4 text-primary">{{ $program->participants->where('status', 'active')->count() }}</div>
                        <small class="text-muted">Active</small>
                    </div>
                </div>
                
                <div class="row text-center mt-3">
                    <div class="col-6">
                        <div class="h4 text-info">{{ $program->participants->where('status', 'enrolled')->count() }}</div>
                        <small class="text-muted">Enrolled</small>
                    </div>
                    <div class="col-6">
                        <div class="h4 text-secondary">{{ $program->participants->where('status', 'dropped')->count() }}</div>
                        <small class="text-muted">Dropped</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Participants List -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Program Participants</h6>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addParticipantModal">
            <i class="bi bi-person-plus"></i> Add Participant
        </button>
    </div>
    <div class="card-body">
        @if($program->participants->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Enrollment Date</th>
                        <th>Status</th>
                        <th>Progress</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($program->participants as $participant)
                    <tr>
                        <td>
                            <strong>{{ $participant->resident->full_name ?? 'N/A' }}</strong>
                            @if($participant->resident?->healthProfile?->is_pregnant)
                                <span class="badge bg-danger ms-1">Pregnant</span>
                            @endif
                        </td>
                        <td>{{ $participant->resident->age ?? 'N/A' }}</td>
                        <td>{{ ucfirst($participant->resident->gender ?? 'N/A') }}</td>
                        <td>{{ $participant->enrollment_date->format('M d, Y') }}</td>
                        <td>
                            @php
                                $statusColors = [
                                    'enrolled' => 'info',
                                    'active' => 'primary',
                                    'completed' => 'success',
                                    'dropped' => 'secondary',
                                    'transferred' => 'warning'
                                ];
                            @endphp
                            <span class="badge bg-{{ $statusColors[$participant->status] ?? 'secondary' }}">
                                {{ ucfirst($participant->status) }}
                            </span>
                        </td>
                        <td>
                            @if($participant->progress_notes)
                                <span class="badge bg-info">
                                    {{ count($participant->progress_notes) }} updates
                                </span>
                            @else
                                <span class="text-muted">No progress</span>
                            @endif
                        </td>
                        <td>
                            <button class="btn btn-sm btn-primary" onclick="viewParticipant({{ $participant->id }})">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-warning" onclick="editParticipant({{ $participant->id }})">
                                <i class="bi bi-pencil"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-4">
            <p class="text-muted">No participants enrolled in this program yet.</p>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addParticipantModal">
                <i class="bi bi-person-plus"></i> Add First Participant
            </button>
        </div>
        @endif
    </div>
</div>

<!-- Add Participant Modal -->
<div class="modal fade" id="addParticipantModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Participant to {{ $program->program_name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('health.programs.add-participant', $program->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Select Resident *</label>
                        <select name="resident_id" class="form-select" required>
                            <option value="">Select resident...</option>
                            @foreach(\App\Models\Resident::whereNotIn('id', $program->participants->pluck('resident_id'))->orderBy('last_name')->get() as $resident)
                                <option value="{{ $resident->id }}">
                                    {{ $resident->full_name }} ({{ $resident->age ?? 'N/A' }} years)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Enrollment Date *</label>
                        <input type="date" name="enrollment_date" class="form-control" required 
                               value="{{ date('Y-m-d') }}">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="enrolled">Enrolled</option>
                            <option value="active">Active</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Initial Notes</label>
                        <textarea name="notes" class="form-control" rows="3" 
                                  placeholder="Any initial notes about this participant..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Participant</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function viewParticipant(id) {
    // Implement view participant details
    alert('View participant with ID: ' + id);
}

function editParticipant(id) {
    // Implement edit participant
    alert('Edit participant with ID: ' + id);
}
</script>
@endpush
@endsection