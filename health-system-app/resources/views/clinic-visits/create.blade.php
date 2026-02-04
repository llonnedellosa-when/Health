@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h1 class="text-2xl font-bold mb-6">Record New Clinic Visit</h1>
            <p class="text-gray-600 mb-6">Create form will go here.</p>
            <a href="{{ route('clinic-visits.index') }}" class="text-blue-600 hover:underline">
                ← Back to Clinic Visits
            </a>
        </div>
    </div>
</div>
@endsection
