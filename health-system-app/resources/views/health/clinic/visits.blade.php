{{-- resources/views/health/clinic/visits.blade.php --}}
@extends('layouts.health')

@section('title', 'Clinic Visits')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h4><i class="bi bi-clipboard-plus"></i> Clinic Visits</h4>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('health.clinic.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Record New Visit
        </a>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('health.clinic.visits') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <input type="date" name="date_from" class="form-control" 
                       value="{{ request('date_from') }}" placeholder="From Date">
            </div>
            <div class="col-md-3">
                <input type="date" name="date_to" class="form-control" 
                       value="{{ request('date_to') }}" placeholder="To Date">
            </div>
            <div class="col-md-3">
                <select name="visit_type" class="form-select">
                    <option value="all">All Visit Types</option>
                    @foreach($visitTypes as $type)
                        <option value="{{ $type }}" {{ request('visit_type') == $type ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_', ' ', $type)) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Search resident..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('health.clinic.visits') }}" class="btn btn-secondary">Clear</a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Visits Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>Resident</th>
                        <th>Type</th>
                        <th>Complaint</th>
                        <th>Vital Signs</th>
                        <th>Diagnosis</th>
                        <th>Follow-up</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($visits as $visit)
                    <tr>
                        <td>
                            {{ $visit->visit_date->format('M d, Y') }}<br>
                            <small class="text-muted">{{ $visit->visit_time }}</small>
                        </td>
                        <td>
                            <strong>{{ $visit->resident->full_name }}</strong><br>
                            <small class="text-muted">Age: {{ $visit->resident->age ?? 'N/A' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-info">
                                {{ ucfirst(str_replace('_', ' ', $visit->visit_type)) }}
                            </span>
                        </td>
                        <td>{{ Str::limit($visit->chief_complaint, 30) }}</td>
                        <td>
                            @if($visit->bp_systolic && $visit->bp_diastolic)
                                <small>BP: {{ $visit->bp_systolic }}/{{ $visit->bp_diastolic }}</small><br>
                            @endif
                            @if($visit->temperature)
                                <small>Temp: {{ $visit->temperature }}°C</small>
                            @endif
                        </td>
                        <td>{{ Str::limit($visit->diagnosis, 30) }}</td>
                        <td>
                            @if($visit->needs_followup && $visit->followup_date)
                                <span class="badge bg-warning">
                                    {{ $visit->followup_date->format('M d') }}
                                </span>
                            @else
                                <span class="badge bg-success">Completed</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('health.clinic.show', $visit->id) }}" 
                                   class="btn btn-primary">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('health.clinic.edit', $visit->id) }}" 
                                   class="btn btn-secondary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-danger" 
                                        onclick="confirmDelete({{ $visit->id }})">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                            <form id="delete-form-{{ $visit->id }}" 
                                  action="{{ route('health.clinic.destroy', $visit->id) }}" 
                                  method="POST" style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">No clinic visits found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $visits->links() }}
        </div>
    </div>
</div>

@push('scripts')
<script>
function confirmDelete(id) {
    if (confirm('Are you sure you want to delete this clinic visit?')) {
        document.getElementById('delete-form-' + id).submit();
    }
}
</script>
@endpush
@endsection