<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health System App</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="flex flex-col items-center justify-center min-h-screen py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8 text-center">
            <div>
                <h1 class="text-4xl font-bold text-gray-900">🏥 Health System</h1>
                <p class="mt-2 text-gray-600">Resident Management System</p>
            </div>
            
            <div class="mt-8 space-y-4">
                @if (Auth::check())
                    <a href="{{ route('dashboard') }}" 
                       class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                        Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" 
                       class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                        Login to System
                    </a>
                    @if (app()->environment('local'))
                        <a href="{{ route('dev.login') }}" 
                           class="w-full flex justify-center py-3 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                            Quick Login (Dev)
                        </a>
                    @endif
                @endif
            </div>
            
            <div class="mt-8 text-sm text-gray-500">
                <p>Laravel {{ app()->version() }}</p>
                <p class="mt-1">PHP {{ PHP_VERSION }}</p>
            </div>
        </div>
    </div>
</body>
</html>