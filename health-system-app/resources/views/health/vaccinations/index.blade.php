{{-- resources/views/health/vaccinations/index.blade.php --}}
@extends('layouts.health')

@section('title', 'Vaccination Records')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h4><i class="bi bi-shield-check"></i> Vaccination Records</h4>
    </div>
    <div class="col-md-4 text-end">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addVaccinationModal">
            <i class="bi bi-plus-circle"></i> Add Vaccination Record
        </button>
    </div>
</div>

<!-- Vaccination Summary -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <i class="bi bi-shield-check" style="font-size: 2rem; color: #27ae60;"></i>
                <div class="stat-number">{{ \App\Models\Vaccination::count() }}</div>
                <div class="stat-label">Total Vaccinations</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <i class="bi bi-people" style="font-size: 2rem; color: #3498db;"></i>
                <div class="stat-number">{{ \App\Models\Vaccination::distinct('resident_id')->count('resident_id') }}</div>
                <div class="stat-label">Unique Individuals</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <i class="bi bi-calendar-check" style="font-size: 2rem; color: #e74c3c;"></i>
                <div class="stat-number">
                    {{ \App\Models\Vaccination::where('next_due_date', '>=', now())->count() }}
                </div>
                <div class="stat-label">Upcoming Doses</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <i class="bi bi-exclamation-triangle" style="font-size: 2rem; color: #f39c12;"></i>
                <div class="stat-number">
                    {{ \App\Models\Vaccination::where('has_adverse_reaction', true)->count() }}
                </div>
                <div class="stat-label">Adverse Reactions</div>
            </div>
        </div>
    </div>
</div>

<!-- Vaccinations Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Resident</th>
                        <th>Vaccine</th>
                        <th>Dose</th>
                        <th>Brand</th>
                        <th>Batch No.</th>
                        <th>Administered By</th>
                        <th>Next Due</th>
                        <th>Reaction</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vaccinations as $vaccination)
                    <tr>
                        <td>{{ $vaccination->vaccination_date->format('M d, Y') }}</td>
                        <td>{{ $vaccination->resident->full_name }}</td>
                        <td>
                            <span class="badge bg-info">{{ $vaccination->vaccine_type }}</span>
                        </td>
                        <td>
                            <span class="badge bg-primary">{{ $vaccination->dose_number }}</span>
                        </td>
                        <td>{{ $vaccination->vaccine_brand ?? 'N/A' }}</td>
                        <td>
                            <small>{{ $vaccination->batch_number ?? 'N/A' }}</small>
                        </td>
                        <td>{{ $vaccination->administered_by ?? 'N/A' }}</td>
                        <td>
                            @if($vaccination->next_due_date)
                                @if($vaccination->next_due_date > now())
                                    <span class="badge bg-warning">
                                        {{ $vaccination->next_due_date->format('M d, Y') }}
                                    </span>
                                @else
                                    <span class="badge bg-danger">Overdue</span>
                                @endif
                            @else
                                <span class="badge bg-success">Complete</span>
                            @endif
                        </td>
                        <td>
                            @if($vaccination->has_adverse_reaction)
                                <span class="badge bg-danger">Yes</span>
                            @else
                                <span class="badge bg-success">No</span>
                            @endif
                        </td>
                        <td>
                            <button class="btn btn-sm btn-primary" onclick="viewVaccination({{ $vaccination->id }})">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center">No vaccination records found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $vaccinations->links() }}
        </div>
    </div>
</div>

<!-- Add Vaccination Modal -->
<div class="modal fade" id="addVaccinationModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Vaccination Record</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('health.vaccinations.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Select Resident *</label>
                                <select name="resident_id" class="form-select" required>
                                    <option value="">Select resident...</option>
                                    @foreach(\App\Models\Resident::orderBy('last_name')->get() as $resident)
                                        <option value="{{ $resident->id }}">
                                            {{ $resident->full_name }} ({{ $resident->age ?? 'N/A' }} years)
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Vaccine Type *</label>
                                <select name="vaccine_type" class="form-select" required>
                                    <option value="">Select vaccine...</option>
                                    <option value="COVID-19">COVID-19 Vaccine</option>
                                    <option value="Influenza">Influenza Vaccine</option>
                                    <option value="Hepatitis B">Hepatitis B Vaccine</option>
                                    <option value="MMR">MMR Vaccine</option>
                                    <option value="Pneumonia">Pneumonia Vaccine</option>
                                    <option value="Tetanus">Tetanus Vaccine</option>
                                    <option value="HPV">HPV Vaccine</option>
                                    <option value="BCG">BCG (Tuberculosis)</option>
                                    <option value="OPV">Oral Polio Vaccine</option>
                                    <option value="Pentavalent">Pentavalent Vaccine</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Dose Number *</label>
                                <select name="dose_number" class="form-select" required>
                                    <option value="">Select dose...</option>
                                    <option value="1st">1st Dose</option>
                                    <option value="2nd">2nd Dose</option>
                                    <option value="3rd">3rd Dose</option>
                                    <option value="booster">Booster Dose</option>
                                    <option value="complete">Complete</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Vaccination Date *</label>
                                <input type="date" name="vaccination_date" class="form-control" required 
                                       value="{{ date('Y-m-d') }}">
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Vaccine Brand</label>
                                <input type="text" name="vaccine_brand" class="form-control" 
                                       placeholder="e.g., Pfizer, Moderna, AstraZeneca">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Batch/Lot Number</label>
                                <input type="text" name="batch_number" class="form-control">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Administered By</label>
                                <input type="text" name="administered_by" class="form-control" 
                                       value="{{ auth()->user()->name }}">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Location</label>
                                <input type="text" name="location" class="form-control" 
                                       value="Barangay Health Center">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Next Due Date</label>
                                <input type="date" name="next_due_date" class="form-control">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="has_adverse_reaction" class="form-check-input" 
                                   id="has_adverse_reaction" value="1">
                            <label class="form-check-label" for="has_adverse_reaction">
                                Adverse Reaction Reported
                            </label>
                        </div>
                    </div>
                    
                    <div class="mb-3" id="adverse_reaction_field" style="display: none;">
                        <label class="form-label">Adverse Reaction Notes</label>
                        <textarea name="adverse_reaction_notes" class="form-control" rows="3" 
                                  placeholder="Describe the adverse reaction..."></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Additional Notes</label>
                        <textarea name="notes" class="form-control" rows="3" 
                                  placeholder="Any additional notes..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Record</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Show/hide adverse reaction field
document.getElementById('has_adverse_reaction').addEventListener('change', function() {
    document.getElementById('adverse_reaction_field').style.display = this.checked ? 'block' : 'none';
});

// View vaccination details
function viewVaccination(id) {
    // You can implement this to show a modal with vaccination details
    alert('View vaccination details for ID: ' + id);
    // In a real implementation, you would fetch the data via AJAX
}
</script>
@endpush
@endsection