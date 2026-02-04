{{-- resources/views/health/dashboard.blade.php --}}
@extends('layouts.health')

@section('title', 'Health Dashboard')

@section('content')
<div class="row">
    <!-- Quick Stats -->
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <i class="bi bi-people-fill" style="font-size: 2rem; color: #3498db;"></i>
                <div class="stat-number">{{ number_format($stats['total_residents']) }}</div>
                <div class="stat-label">Total Residents</div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <i class="bi bi-clipboard-check" style="font-size: 2rem; color: #27ae60;"></i>
                <div class="stat-number">{{ number_format($stats['total_with_health_profile']) }}</div>
                <div class="stat-label">Health Profiles</div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <i class="bi bi-calendar-check" style="font-size: 2rem; color: #e74c3c;"></i>
                <div class="stat-number">{{ $stats['today_visits'] }}</div>
                <div class="stat-label">Today's Visits</div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <i class="bi bi-shield-check" style="font-size: 2rem; color: #f39c12;"></i>
                <div class="stat-number">{{ number_format($stats['total_vaccinations']) }}</div>
                <div class="stat-label">Vaccinations</div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Age Distribution Chart -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-bar-chart"></i> Age Distribution</h6>
            </div>
            <div class="card-body">
                <canvas id="ageChart"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Gender Distribution -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-pie-chart"></i> Gender Distribution</h6>
            </div>
            <div class="card-body">
                <canvas id="genderChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Clinic Visits -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-clock-history"></i> Recent Clinic Visits</h6>
                <a href="{{ route('health.clinic.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle"></i> New Visit
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Resident</th>
                                <th>Type</th>
                                <th>Complaint</th>
                                <th>Attended By</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentVisits as $visit)
                            <tr>
                                <td>{{ $visit->visit_date->format('M d, Y') }}</td>
                                <td>{{ $visit->resident->full_name ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ ucfirst($visit->visit_type) }}
                                    </span>
                                </td>
                                <td>{{ Str::limit($visit->chief_complaint, 30) }}</td>
                                <td>{{ $visit->attendedBy->name ?? 'N/A' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-lightning"></i> Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('health.clinic.create') }}" class="btn btn-primary">
                        <i class="bi bi-clipboard-plus"></i> Record Clinic Visit
                    </a>
                    <a href="{{ route('health.residents.index') }}" class="btn btn-success">
                        <i class="bi bi-person-plus"></i> Manage Health Profiles
                    </a>
                    <a href="{{ route('health.reports.index') }}" class="btn btn-info">
                        <i class="bi bi-file-earmark-bar-graph"></i> Generate Reports
                    </a>
                    <a href="{{ route('health.programs.index') }}" class="btn btn-warning">
                        <i class="bi bi-clipboard-data"></i> View Programs
                    </a>
                </div>
                
                <!-- Upcoming Follow-ups -->
                <div class="mt-4">
                    <h6><i class="bi bi-calendar-event"></i> Upcoming Follow-ups</h6>
                    <p class="text-muted">Next 7 days: {{ $stats['upcoming_followups'] }} residents</p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Age Distribution Chart
    const ageCtx = document.getElementById('ageChart').getContext('2d');
    new Chart(ageCtx, {
        type: 'bar',
        data: {
            labels: ['Children (0-12)', 'Teens (13-19)', 'Adults (20-59)', 'Seniors (60+)'],
            datasets: [{
                label: 'Population',
                data: [
                    {{ $ageDistribution['children'] }},
                    {{ $ageDistribution['teens'] }},
                    {{ $ageDistribution['adults'] }},
                    {{ $ageDistribution['seniors'] }}
                ],
                backgroundColor: [
                    '#3498db',
                    '#2ecc71',
                    '#f39c12',
                    '#9b59b6'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });

    // Gender Distribution Chart
    const genderCtx = document.getElementById('genderChart').getContext('2d');
    new Chart(genderCtx, {
        type: 'doughnut',
        data: {
            labels: ['Male', 'Female'],
            datasets: [{
                data: [
                    {{ $genderDistribution['male'] ?? 0 }},
                    {{ $genderDistribution['female'] ?? 0 }}
                ],
                backgroundColor: [
                    '#3498db',
                    '#e74c3c'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>
@endpush
@endsection