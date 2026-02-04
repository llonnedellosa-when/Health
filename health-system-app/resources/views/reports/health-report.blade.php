
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $report['title'] }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { margin: 0; color: #2c3e50; }
        .header .subtitle { color: #7f8c8d; margin: 5px 0; }
        .info { margin-bottom: 20px; }
        .info table { width: 100%; border-collapse: collapse; }
        .info table th, .info table td { text-align: left; padding: 8px; border-bottom: 1px solid #ddd; }
        .info table th { background-color: #f8f9fa; font-weight: bold; }
        .section { margin-bottom: 30px; }
        .section h3 { color: #3498db; border-bottom: 1px solid #3498db; padding-bottom: 5px; }
        .chart-container { margin: 20px 0; }
        .footer { margin-top: 50px; text-align: center; color: #7f8c8d; font-size: 10px; border-top: 1px solid #ddd; padding-top: 10px; }
        .signature { margin-top: 50px; }
        .signature .line { width: 300px; border-top: 1px solid #333; margin: 40px auto 10px; }
        .signature .label { text-align: center; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin: 20px 0; }
        .stat-box { border: 1px solid #ddd; padding: 15px; border-radius: 5px; text-align: center; }
        .stat-box .number { font-size: 24px; font-weight: bold; color: #2c3e50; }
        .stat-box .label { font-size: 12px; color: #7f8c8d; margin-top: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $report['title'] }}</h1>
        <div class="subtitle">Barangay Health Management System</div>
        <div class="subtitle">Generated on: {{ $generated_date }} at {{ $generated_time }}</div>
    </div>

    @if($report_type === 'demographic')
        <div class="stats-grid">
            <div class="stat-box">
                <div class="number">{{ number_format($report['total_residents']) }}</div>
                <div class="label">Total Residents</div>
            </div>
            <div class="stat-box">
                <div class="number">{{ number_format($report['with_health_profile']) }}</div>
                <div class="label">With Health Profile</div>
            </div>
            <div class="stat-box">
                <div class="number">{{ $report['coverage_rate'] }}%</div>
                <div class="label">Coverage Rate</div>
            </div>
            <div class="stat-box">
                <div class="number">{{ number_format($report['pregnant_women']) }}</div>
                <div class="label">Pregnant Women</div>
            </div>
        </div>

        <div class="section">
            <h3>Age Distribution</h3>
            <table class="info">
                <thead>
                    <tr>
                        <th>Age Group</th>
                        <th>Count</th>
                        <th>Percentage</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $total = $report['total_residents'];
                    @endphp
                    @foreach($report['age_distribution'] as $group => $count)
                    <tr>
                        <td>{{ $group }}</td>
                        <td>{{ $count }}</td>
                        <td>{{ $total > 0 ? round(($count / $total) * 100, 2) : 0 }}%</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="section">
            <h3>Gender Distribution</h3>
            <table class="info">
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
                        <td>{{ $total > 0 ? round(($count / $total) * 100, 2) : 0 }}%</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @elseif($report_type === 'clinic')
        <div class="stats-grid">
            <div class="stat-box">
                <div class="number">{{ number_format($report['total_visits']) }}</div>
                <div class="label">Total Visits</div>
            </div>
            <div class="stat-box">
                <div class="number">{{ $report['average_daily_visits'] }}</div>
                <div class="label">Avg Daily Visits</div>
            </div>
            <div class="stat-box">
                <div class="number">{{ $report['followup_rate'] }}%</div>
                <div class="label">Follow-up Rate</div>
            </div>
            <div class="stat-box">
                <div class="number">{{ $report['common_diagnoses']->count() }}</div>
                <div class="label">Unique Diagnoses</div>
            </div>
        </div>

        <div class="section">
            <h3>Visit Types</h3>
            <table class="info">
                <thead>
                    <tr>
                        <th>Visit Type</th>
                        <th>Count</th>
                        <th>Percentage</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalVisits = $report['total_visits'];
                    @endphp
                    @foreach($report['visit_types'] as $type => $count)
                    <tr>
                        <td>{{ ucfirst(str_replace('_', ' ', $type)) }}</td>
                        <td>{{ $count }}</td>
                        <td>{{ $totalVisits > 0 ? round(($count / $totalVisits) * 100, 2) : 0 }}%</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="section">
            <h3>Top 10 Diagnoses</h3>
            <table class="info">
                <thead>
                    <tr>
                        <th>Diagnosis</th>
                        <th>Count</th>
                        <th>Percentage</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($report['common_diagnoses'] as $diagnosis => $count)
                    <tr>
                        <td>{{ $diagnosis }}</td>
                        <td>{{ $count }}</td>
                        <td>{{ $totalVisits > 0 ? round(($count / $totalVisits) * 100, 2) : 0 }}%</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @elseif($report_type === 'vaccination')
        <div class="stats-grid">
            <div class="stat-box">
                <div class="number">{{ number_format($report['total_vaccinations']) }}</div>
                <div class="label">Total Vaccinations</div>
            </div>
            <div class="stat-box">
                <div class="number">{{ number_format($report['unique_vaccinated']) }}</div>
                <div class="label">Unique Individuals</div>
            </div>
            <div class="stat-box">
                <div class="number">{{ $report['coverage_rate'] }}%</div>
                <div class="label">Coverage Rate</div>
            </div>
            <div class="stat-box">
                <div class="number">{{ $report['adverse_reactions'] }}</div>
                <div class="label">Adverse Reactions</div>
            </div>
        </div>

        <div class="section">
            <h3>Vaccine Statistics</h3>
            <table class="info">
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
                        <td>{{ $vaccine }}</td>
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
        <div class="stats-grid">
            <div class="stat-box">
                <div class="number">{{ number_format($report['total_pregnant']) }}</div>
                <div class="label">Pregnant Women</div>
            </div>
            <div class="stat-box">
                <div class="number">{{ number_format($report['high_risk_pregnancies']) }}</div>
                <div class="label">High Risk</div>
            </div>
            <div class="stat-box">
                <div class="number">{{ $report['prenatal_care_coverage'] }}%</div>
                <div class="label">Prenatal Coverage</div>
            </div>
            <div class="stat-box">
                <div class="number">{{ $report['average_prenatal_visits'] }}</div>
                <div class="label">Avg Visits</div>
            </div>
        </div>

        <div class="section">
            <h3>Pregnancy Trimester Distribution</h3>
            <table class="info">
                <thead>
                    <tr>
                        <th>Trimester</th>
                        <th>Count</th>
                        <th>Percentage</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalPregnant = $report['total_pregnant'];
                    @endphp
                    @foreach($report['pregnancy_week_distribution'] as $trimester => $count)
                    <tr>
                        <td>{{ ucfirst(str_replace('_', ' ', $trimester)) }}</td>
                        <td>{{ $count }}</td>
                        <td>{{ $totalPregnant > 0 ? round(($count / $totalPregnant) * 100, 2) : 0 }}%</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @elseif($report_type === 'program')
        <div class="stats-grid">
            <div class="stat-box">
                <div class="number">{{ number_format($report['total_programs']) }}</div>
                <div class="label">Total Programs</div>
            </div>
            <div class="stat-box">
                <div class="number">{{ number_format($report['total_participants']) }}</div>
                <div class="label">Total Participants</div>
            </div>
            <div class="stat-box">
                <div class="number">{{ number_format($report['active_programs']) }}</div>
                <div class="label">Active Programs</div>
            </div>
            <div class="stat-box">
                <div class="number">{{ $report['average_participants_per_program'] }}</div>
                <div class="label">Avg Participants</div>
            </div>
        </div>

        <div class="section">
            <h3>Program Types</h3>
            <table class="info">
                <thead>
                    <tr>
                        <th>Program Type</th>
                        <th>Count</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($report['program_type_distribution'] as $type => $count)
                    <tr>
                        <td>{{ ucfirst(str_replace('_', ' ', $type)) }}</td>
                        <td>{{ $count }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @endif

    <div class="footer">
        <p>This report was generated automatically by the Barangay Health Management System.</p>
        <p>For questions or concerns, please contact the Barangay Health Office.</p>
    </div>
</body>
</html>