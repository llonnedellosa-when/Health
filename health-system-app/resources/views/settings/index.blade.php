@extends('layouts.app')

@section('title', 'Settings')

@section('content')
<div class="space-y-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">System Settings</h1>
        <p class="text-gray-600">Configure system preferences and users</p>
    </div>

    <!-- General Settings -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">General Settings</h2>
        <form action="{{ route('settings.update') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">System Name</label>
                    <input type="text" name="system_name" value="{{ $settings['system_name'] }}" 
                           class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Barangay Name</label>
                    <input type="text" name="barangay_name" value="{{ $settings['barangay_name'] }}" 
                           class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Low Stock Threshold</label>
                    <input type="number" name="low_stock_threshold" value="{{ $settings['low_stock_threshold'] }}" 
                           class="w-full border rounded-lg px-3 py-2">
                    <p class="text-sm text-gray-500 mt-1">Items below this quantity will trigger low stock alerts</p>
                </div>
            </div>
            <div class="mt-6">
                <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg">
                    Save Changes
                </button>
            </div>
        </form>
    </div>

    <!-- User Management -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-900">User Management</h2>
            <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center">
                <i class="fas fa-user-plus mr-2"></i> Add User
            </button>
        </div>
        
        <div class="space-y-4">
            @foreach($users as $user)
            <div class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                        <span class="font-bold text-purple-800">{{ substr($user->name, 0, 1) }}</span>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">{{ $user->name }}</p>
                        <p class="text-sm text-gray-500">{{ $user->email }}</p>
                    </div>
                </div>
                <div class="flex space-x-2">
                    <button class="text-blue-600 hover:text-blue-800">
                        <i class="fas fa-edit"></i>
                    </button>
                    @if($user->id !== Auth::id())
                    <button class="text-red-600 hover:text-red-800">
                        <i class="fas fa-trash"></i>
                    </button>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Backup & Restore -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Backup & Restore</h2>
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="font-medium text-gray-900">Database Backup</p>
                    <p class="text-sm text-gray-500">Create a backup of all system data</p>
                </div>
                <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                    <i class="fas fa-database mr-2"></i> Backup Now
                </button>
            </div>
            <div class="flex items-center justify-between">
                <div>
                    <p class="font-medium text-gray-900">Restore Database</p>
                    <p class="text-sm text-gray-500">Restore from a previous backup</p>
                </div>
                <input type="file" class="border rounded-lg px-3 py-2">
            </div>
        </div>
    </div>
</div>
@endsection