{{-- resources/views/health/programs/index.blade.php --}}
@extends('layouts.health')

@section('title', 'Health Programs')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h4><i class="bi bi-clipboard-data"></i> Health Programs</h4>
    </div>
    <div class="col-md-4 text-end">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProgramModal">
            <i class="bi bi-plus-circle"></i> Add Program
        </button>
    </div>
</div>

<!-- Programs Statistics -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <i class="bi bi-clipboard-check" style="font-size: 2rem; color: #3498db;"></i>
                <div class="stat-number">{{ $programs->count() }}</div>
                <div class="stat-label">Total Programs</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <i class="bi bi-check-circle" style="font-size: 2rem; color: #27ae60;"></i>
                <div class="stat-number">{{ $programs->where('is_active', true)->count() }}</div>
                <div class="stat-label">Active Programs</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <i class="bi bi-people" style="font-size: 2rem; color: #e74c3c;"></i>
                <div class="stat-number">{{ $programs->sum('participants_count') }}</div>
                <div class="stat-label">Total Participants</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <i class="bi bi-bar-chart" style="font-size: 2rem; color: #f39c12;"></i>
                <div class="stat-number">{{ $programs->avg('completion_rate') ? round($programs->avg('completion_rate'), 1) . '%' : '0%' }}</div>
                <div class="stat-label">Avg. Completion</div>
            </div>
        </div>
    </div>
</div>

<!-- Programs List -->
<div class="row">
    @foreach($programs as $program)
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">{{ $program->program_name }}</h6>
                <span class="badge bg-{{ $program->is_active ? 'success' : 'secondary' }}">
                    {{ $program->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>
            <div class="card-body">
                <p class="text-muted">{{ Str::limit($program->description, 100) }}</p>
                
                <div class="mb-3">
                    <small class="text-muted">Program Type:</small>
                    <div>
                        <span class="badge bg-info">
                            {{ ucfirst(str_replace('_', ' ', $program->program_type)) }}
                        </span>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-6">
                        <small class="text-muted">Participants:</small>
                        <div class="fw-bold">{{ $program->participants_count }}</div>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Completion:</small>
                        <div class="fw-bold">{{ $program->completion_rate }}%</div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <small class="text-muted">Duration:</small>
                    <div>
                        {{ $program->start_date->format('M d, Y') }}
                        @if($program->end_date)
                            - {{ $program->end_date->format('M d, Y') }}
                        @else
                            - Ongoing
                        @endif
                    </div>
                </div>
                
                @if($program->target_participants)
                <div class="progress mb-3" style="height: 10px;">
                    <div class="progress-bar bg-success" role="progressbar" 
                         style="width: {{ min(100, ($program->participants_count / $program->target_participants) * 100) }}%">
                    </div>
                </div>
                <small class="text-muted">
                    {{ $program->participants_count }} of {{ $program->target_participants }} targeted
                </small>
                @endif
            </div>
            <div class="card-footer">
                <button class="btn btn-sm btn-primary" onclick="viewProgram({{ $program->id }})">
                    <i class="bi bi-eye"></i> View Details
                </button>
                <button class="btn btn-sm btn-secondary" onclick="editProgram({{ $program->id }})">
                    <i class="bi bi-pencil"></i> Edit
                </button>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Add Program Modal -->
<div class="modal fade" id="addProgramModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Health Program</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('health.programs.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Program Name *</label>
                                <input type="text" name="program_name" class="form-control" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Program Code *</label>
                                <input type="text" name="program_code" class="form-control" required 
                                       placeholder="e.g., IMM-2024, PRENATAL-01">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Program Type *</label>
                                <select name="program_type" class="form-select" required>
                                    <option value="">Select type...</option>
                                    <option value="immunization">Immunization</option>
                                    <option value="prenatal">Prenatal Care</option>
                                    <option value="family_planning">Family Planning</option>
                                    <option value="nutrition">Nutrition</option>
                                    <option value="dental">Dental Health</option>
                                    <option value="tb_dots">TB-DOTS</option>
                                    <option value="mental_health">Mental Health</option>
                                    <option value="senior_citizen">Senior Citizen</option>
                                    <option value="child_health">Child Health</option>
                                    <option value="disability">Disability Services</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Start Date *</label>
                                <input type="date" name="start_date" class="form-control" required 
                                       value="{{ date('Y-m-d') }}">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">End Date</label>
                                <input type="date" name="end_date" class="form-control">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Target Participants</label>
                                <input type="number" name="target_participants" class="form-control" 
                                       min="1" placeholder="Optional">
                            </div>
                            
                            <div class="mb-3">
                                <div class="form-check">
                                    <input type="checkbox" name="is_active" class="form-check-input" 
                                           id="is_active" value="1" checked>
                                    <label class="form-check-label" for="is_active">Active Program</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Requirements (one per line)</label>
                        <textarea name="requirements" class="form-control" rows="3" 
                                  placeholder="e.g., Birth Certificate&#10;PhilHealth ID&#10;Medical Certificate"></textarea>
                        <small class="text-muted">Enter each requirement on a new line</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Program</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function viewProgram(id) {
    // Implement view program details
    window.location.href = "{{ url('health/programs') }}/" + id;
}

function editProgram(id) {
    // Implement edit program
    alert('Edit program with ID: ' + id);
}
</script>
@endpush
@endsection