{{-- resources/views/health/reports/result.blade.php --}}
@extends('layouts.health')

@section('title', $report['title'])

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h4><i class="bi bi-file-earmark-bar-graph"></i> {{ $report['title'] }}</h4>
        <p class="text-muted">Generated on: {{ $report['generated_at'] }}</p>
    </div>
    <div class="col-md-4 text-end">
        <div class="btn-group">
            <a href="{{ route('health.reports.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
            <a href="{{ route('health.reports.generate', array_merge(['format' => 'pdf', 'report_type' => $report_type], $filters)) }}" 
               class="btn btn-danger">
                <i class="bi bi-file-pdf"></i> Export PDF
            </a>
            <a href="{{ route('health.reports.generate', array_merge(['format' => 'excel', 'report_type' => $report_type], $filters)) }}" 
               class="btn btn-success">
                <i class="bi bi-file-excel"></i> Export Excel
            </a>
        </div>
    </div>
</div>

<!-- Report Summary -->
<div class="card mb-4">
    <div class="card-header">
        <h6 class="mb-0">Report Summary</h6>
    </div>
    <div class="card-body">
        <div class="row">
            @if($report_type === 'demographic')
                <div class="col-md-3 text-center mb-3">
                    <div class="display-6 text-primary">{{ number_format($report['total_residents']) }}</div>
                    <small class="text-muted">Total Residents</small>
                </div>
                <div class="col-md-3 text-center mb-3">
                    <div class="display-6 text-success">{{ $report['coverage_rate'] }}%</div>
                    <small class="text-muted">Health Profile Coverage</small>
                </div>
                <div class="col-md-3 text-center mb-3">
                    <div class="display-6 text-danger">{{ number_format($report['pregnant_women']) }}</div>
                    <small class="text-muted">Pregnant Women</small>
                </div>
                <div class="col-md-3 text-center mb-3">
                    <div class="display-6 text-warning">{{ number_format($report['chronic_conditions']) }}</div>
                    <small class="text-muted">Chronic Conditions</small>
                </div>
                
            @elseif($report_type === 'clinic')
                <div class="col-md-3 text-center mb-3">
                    <div class="display-6 text-primary">{{ number_format($report['total_visits']) }}</div>
                    <small class="text-muted">Total Visits</small>
                </div>
                <div class="col-md-3 text-center mb-3">
                    <div class="display-6 text-success">{{ $report['average_daily_visits'] }}</div>
                    <small class="text-muted">Average Daily Visits</small>
                </div>
                <div class="col-md-3 text-center mb-3">
                    <div class="display-6 text-warning">{{ $report['followup_rate'] }}%</div>
                    <small class="text-muted">Follow-up Rate</small>
                </div>
                <div class="col-md-3 text-center mb-3">
                    <div class="display-6 text-info">{{ $report['common_diagnoses']->count() }}</div>
                    <small class="text-muted">Unique Diagnoses</small>
                </div>
                
            @elseif($report_type === 'vaccination')
                <div class="col-md-3 text-center mb-3">
                    <div class="display-6 text-primary">{{ number_format($report['total_vaccinations']) }}</div>
                    <small class="text-muted">Total Vaccinations</small>
                </div>
                <div class="col-md-3 text-center mb-3">
                    <div class="display-6 text-success">{{ $report['coverage_rate'] }}%</div>
                    <small class="text-muted">Coverage Rate</small>
                </div>
                <div class="col-md-3 text-center mb-3">
                    <div class="display-6 text-warning">{{ number_format($report['upcoming_vaccinations']) }}</div>
                    <small class="text-muted">Upcoming Vaccinations</small>
                </div>
                <div class="col-md-3 text-center mb-3">
                    <div class="display-6 text-danger">{{ number_format($report['adverse_reactions']) }}</div>
                    <small class="text-muted">Adverse Reactions</small>
                </div>
                
            @elseif($report_type === 'maternal')
                <div class="col-md-3 text-center mb-3">
                    <div class="display-6 text-primary">{{ number_format($report['total_pregnant']) }}</div>
                    <small class="text-muted">Pregnant Women</small>
                </div>
                <div class="col-md-3 text-center mb-3">
                    <div class="display-6 text-danger">{{ number_format($report['high_risk_pregnancies']) }}</div>
                    <small class="text-muted">High Risk</small>
                </div>
                <div class="col-md-3 text-center mb-3">
                    <div class="display-6 text-success">{{ $report['prenatal_care_coverage'] }}%</div>
                    <small class="text-muted">Prenatal Coverage</small>
                </div>
                <div class="col-md-3 text-center mb-3">
                    <div class="display-6 text-info">{{ $report['average_prenatal_visits'] }}</div>
                    <small class="text-muted">Avg Prenatal Visits</small>
                </div>
                
            @elseif($report_type === 'program')
                <div class="col-md-3 text-center mb-3">
                    <div class="display-6 text-primary">{{ number_format($report['total_programs']) }}</div>
                    <small class="text-muted">Total Programs</small>
                </div>
                <div class="col-md-3 text-center mb-3">
                    <div class="display-6 text-success">{{ number_format($report['total_participants']) }}</div>
                    <small class="text-muted">Total Participants</small>
                </div>
                <div class="col-md-3 text-center mb-3">
                    <div class="display-6 text-warning">{{ number_format($report['active_programs']) }}</div>
                    <small class="text-muted">Active Programs</small>
                </div>
                <div class="col-md-3 text-center mb-3">
                    <div class="display-6 text-info">{{ $report['average_participants_per_program'] }}</div>
                    <small class="text-muted">Avg per Program</small>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Detailed Report -->
<div class="card">
    <div class="card-body">
        @if($report_type === 'demographic')
            <!-- Age Distribution -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5>Age Distribution</h5>
                    <canvas id="ageChart" height="200"></canvas>
                </div>
                <div class="col-md-6">
                    <h5>Gender Distribution</h5>
                    <canvas id="genderChart" height="200"></canvas>
                </div>
            </div>
            
            <!-- Detailed Tables -->
            <div class="row">
                <div class="col-md-6">
                    <h5>Age Groups</h5>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Age Group</th>
                                    <th>Count</th>
                                    <th>Percentage</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($report['age_distribution'] as $group => $count)
                                <tr>
                                    <td>{{ $group }}</td>
                                    <td>{{ $count }}</td>
                                    <td>{{ $report['total_residents'] > 0 ? round(($count / $report['total_residents']) * 100, 2) : 0 }}%</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-md-6">
                    <h5>Gender Distribution</h5>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Gender</th>
                                    <th>Count</th>
                                    <th>Percentage</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($report['gender_distribution'] as $gender => $count)
                                <tr>
                                    <td>{{ ucfirst($gender) }}</td>
                                    <td>{{ $count }}</td>
                                    <td>{{ $report['total_residents'] > 0 ? round(($count / $report['total_residents']) * 100, 2) : 0 }}%</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
        @elseif($report_type === 'clinic')
            <!-- Visit Types Chart -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5>Visit Types Distribution</h5>
                    <canvas id="visitTypesChart" height="250"></canvas>
                </div>
                <div class="col-md-6">
                    <h5>Monthly Trend</h5>
                    <canvas id="monthlyTrendChart" height="250"></canvas>
                </div>
            </div>
            
            <!-- Top Diagnoses -->
            <h5>Top 10 Diagnoses</h5>
            <div class="table-responsive mb-4">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Diagnosis</th>
                            <th>Count</th>
                            <th>Percentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($report['common_diagnoses'] as $diagnosis => $count)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $diagnosis }}</td>
                            <td>{{ $count }}</td>
                            <td>{{ $report['total_visits'] > 0 ? round(($count / $report['total_visits']) * 100, 2) : 0 }}%</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
        @elseif($report_type === 'vaccination')
            <!-- Vaccine Statistics -->
            <h5>Vaccine Statistics</h5>
            <div class="table-responsive mb-4">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Vaccine Type</th>
                            <th>Total</th>
                            <th>1st Dose</th>
                            <th>2nd Dose</th>
                            <th>Booster</th>
                            <th>Complete</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($report['vaccine_statistics'] as $vaccine => $stats)
                        <tr>
                            <td><strong>{{ $vaccine }}</strong></td>
                            <td>{{ $stats['total'] }}</td>
                            <td>{{ $stats['first_dose'] }}</td>
                            <td>{{ $stats['second_dose'] }}</td>
                            <td>{{ $stats['booster'] }}</td>
                            <td>{{ $stats['complete'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
        @elseif($report_type === 'maternal')
            <!-- Pregnancy Distribution -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5>Pregnancy Trimester Distribution</h5>
                    <canvas id="pregnancyChart" height="200"></canvas>
                </div>
                <div class="col-md-6">
                    <h5>Age Group of Pregnant Women</h5>
                    <canvas id="pregnantAgeChart" height="200"></canvas>
                </div>
            </div>
            
        @elseif($report_type === 'program')
            <!-- Program Types -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5>Program Type Distribution</h5>
                    <canvas id="programTypesChart" height="200"></canvas>
                </div>
                <div class="col-md-6">
                    <h5>Participant Status</h5>
                    <canvas id="participantStatusChart" height="200"></canvas>
                </div>
            </div>
            
            <!-- Program Completion -->
            @if(!empty($report['program_completion_rates']))
            <h5>Program Completion Rates</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Program</th>
                            <th>Completion Rate</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($report['program_completion_rates'] as $program => $rate)
                        <tr>
                            <td>{{ $program }}</td>
                            <td>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar {{ $rate >= 70 ? 'bg-success' : ($rate >= 40 ? 'bg-warning' : 'bg-danger') }}" 
                                         role="progressbar" style="width: {{ $rate }}%">
                                        {{ $rate }}%
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($rate >= 70)
                                    <span class="badge bg-success">Excellent</span>
                                @elseif($rate >= 40)
                                    <span class="badge bg-warning">Moderate</span>
                                @else
                                    <span class="badge bg-danger">Poor</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        @endif
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
@if($report_type === 'demographic')
    // Age Distribution Chart
    new Chart(document.getElementById('ageChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_keys($report['age_distribution'])) !!},
            datasets: [{
                label: 'Residents',
                data: {!! json_encode(array_values($report['age_distribution'])) !!},
                backgroundColor: ['#3498db', '#2ecc71', '#f39c12', '#9b59b6']
            }]
        }
    });

    // Gender Distribution Chart
    new Chart(document.getElementById('genderChart'), {
        type: 'pie',
        data: {
            labels: {!! json_encode(array_keys($report['gender_distribution'])) !!},
            datasets: [{
                data: {!! json_encode(array_values($report['gender_distribution'])) !!},
                backgroundColor: ['#3498db', '#e74c3c']
            }]
        }
    });

@elseif($report_type === 'clinic')
    // Visit Types Chart
    new Chart(document.getElementById('visitTypesChart'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode(array_keys($report['visit_types']->toArray())) !!},
            datasets: [{
                data: {!! json_encode(array_values($report['visit_types']->toArray())) !!},
                backgroundColor: ['#3498db', '#2ecc71', '#f39c12', '#9b59b6', '#e74c3c', '#1abc9c']
            }]
        }
    });

    // Monthly Trend Chart
    new Chart(document.getElementById('monthlyTrendChart'), {
        type: 'line',
        data: {
            labels: {!! json_encode(array_keys($report['monthly_trend']->toArray())) !!},
            datasets: [{
                label: 'Visits',
                data: {!! json_encode(array_values($report['monthly_trend']->toArray())) !!},
                borderColor: '#3498db',
                fill: false
            }]
        }
    });

@elseif($report_type === 'maternal')
    // Pregnancy Chart
    new Chart(document.getElementById('pregnancyChart'), {
        type: 'pie',
        data: {
            labels: ['First Trimester', 'Second Trimester', 'Third Trimester'],
            datasets: [{
                data: {!! json_encode(array_values($report['pregnancy_week_distribution'])) !!},
                backgroundColor: ['#3498db', '#2ecc71', '#f39c12']
            }]
        }
    });

    // Pregnant Age Chart
    new Chart(document.getElementById('pregnantAgeChart'), {
        type: 'bar',
        data: {
            labels: ['Under 18', '18-35', 'Over 35'],
            datasets: [{
                label: 'Pregnant Women',
                data: {!! json_encode(array_values($report['pregnant_age_distribution'])) !!},
                backgroundColor: ['#e74c3c', '#3498db', '#9b59b6']
            }]
        }
    });

@elseif($report_type === 'program')
    // Program Types Chart
    new Chart(document.getElementById('programTypesChart'), {
        type: 'pie',
        data: {
            labels: {!! json_encode(array_keys($report['program_type_distribution']->toArray())) !!},
            datasets: [{
                data: {!! json_encode(array_values($report['program_type_distribution']->toArray())) !!},
                backgroundColor: ['#3498db', '#2ecc71', '#f39c12', '#9b59b6', '#e74c3c']
            }]
        }
    });

    // Participant Status Chart
    @if(!empty($report['participant_status']))
    new Chart(document.getElementById('participantStatusChart'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode(array_keys($report['participant_status'])) !!},
            datasets: [{
                data: {!! json_encode(array_values($report['participant_status'])) !!},
                backgroundColor: ['#3498db', '#2ecc71', '#f39c12', '#e74c3c', '#9b59b6']
            }]
        }
    });
    @endif
@endif
</script>
@endpush
@endsection