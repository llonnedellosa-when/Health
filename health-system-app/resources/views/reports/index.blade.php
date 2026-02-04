@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<div class="space-y-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Reports & Analytics</h1>
        <p class="text-gray-600">Generate and export system reports</p>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Generate Report</h2>
        <form action="{{ route('reports.generate') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Report Type</label>
                    <select name="report_type" class="w-full border rounded-lg px-3 py-2" required>
                        <option value="monthly">Monthly Health Report</option>
                        <option value="vaccination">Vaccination Report</option>
                        <option value="inventory">Inventory Report</option>
                        <option value="demographic">Demographic Report</option>
                        <option value="clinic">Clinic Visits Report</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
                    <input type="date" name="start_date" value="{{ date('Y-m-01') }}" 
                           class="w-full border rounded-lg px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">End Date</label>
                    <input type="date" name="end_date" value="{{ date('Y-m-d') }}" 
                           class="w-full border rounded-lg px-3 py-2" required>
                </div>
            </div>
            <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg">
                Generate Report
            </button>
        </form>
    </div>

    @if(isset($reportData))
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">{{ $reportData['type'] }}</h2>
                    <p class="text-gray-600">{{ $reportData['period'] }}</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('reports.export', 'pdf') }}" 
                       class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg flex items-center">
                        <i class="fas fa-file-pdf mr-2"></i> PDF
                    </a>
                    <a href="{{ route('reports.export', 'excel') }}" 
                       class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center">
                        <i class="fas fa-file-excel mr-2"></i> Excel
                    </a>
                </div>
            </div>

            <!-- Summary Statistics -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                @foreach($reportData['summary'] as $stat)
                <div class="bg-gray-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-600">{{ $stat['label'] }}</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stat['value'] }}</p>
                </div>
                @endforeach
            </div>

            <!-- Report Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            @foreach($reportData['headers'] as $header)
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ $header }}
                            </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($reportData['rows'] as $row)
                        <tr>
                            @foreach($row as $cell)
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $cell }}
                            </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection