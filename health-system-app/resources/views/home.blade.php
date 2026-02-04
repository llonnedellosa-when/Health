<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Barangay Health Management</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar {
            transition: all 0.3s ease;
        }
        .main-content {
            transition: all 0.3s ease;
        }
        .dashboard-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        .stat-badge {
            font-size: 0.75rem;
            padding: 2px 8px;
            border-radius: 10px;
        }
        .notification-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            position: absolute;
            top: 8px;
            right: 8px;
        }
        .table-row:hover {
            background-color: #f9fafb;
        }
    </style>
</head>
<body class="font-sans bg-gray-50">
    <!-- Admin Dashboard Layout -->
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="sidebar bg-gray-900 text-white w-64 space-y-6 py-7 px-2 absolute inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0 transition duration-200 ease-in-out">
            <!-- Logo -->
            <div class="flex items-center space-x-2 px-4">
                <i class="fas fa-heartbeat text-2xl text-purple-400"></i>
                <span class="text-xl font-bold">Health Admin</span>
            </div>

            <!-- Admin Profile -->
            <div class="px-4 py-4 border-b border-gray-800">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-purple-600 flex items-center justify-center">
                        <span class="font-bold">A</span>
                    </div>
                    <div class="ml-3">
                        <p class="font-medium">Barangay Admin</p>
                        <p class="text-xs text-gray-400">Administrator</p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav>
                <a href="#" class="block py-2.5 px-4 rounded transition duration-200 bg-purple-700">
                    <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                </a>
                <a href="#" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-800 mt-1">
                    <i class="fas fa-users mr-2"></i>Residents
                </a>
                <a href="#" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-800 mt-1">
                    <i class="fas fa-stethoscope mr-2"></i>Clinic Visits
                </a>
                <a href="#" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-800 mt-1">
                    <i class="fas fa-syringe mr-2"></i>Vaccinations
                </a>
                <a href="#" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-800 mt-1">
                    <i class="fas fa-baby mr-2"></i>Maternal Care
                </a>
                <a href="#" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-800 mt-1">
                    <i class="fas fa-chart-line mr-2"></i>Reports
                </a>
                <a href="#" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-800 mt-1">
                    <i class="fas fa-cog mr-2"></i>Settings
                </a>
            </nav>

            <!-- Logout -->
            <div class="absolute bottom-0 w-full px-4 py-4 border-t border-gray-800">
                <a href="#" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-800">
                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content flex-1 flex flex-col overflow-hidden">
            <!-- Top Bar -->
            <header class="flex items-center justify-between px-6 py-4 bg-white shadow-sm">
                <div class="flex items-center">
                    <button id="sidebarToggle" class="text-gray-500 focus:outline-none md:hidden">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <div class="ml-4">
                        <h1 class="text-2xl font-bold text-gray-800">Admin Dashboard</h1>
                        <p class="text-sm text-gray-600">Barangay Health Management System</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <!-- Notifications -->
                    <div class="relative">
                        <button class="text-gray-500 hover:text-gray-700 focus:outline-none">
                            <i class="fas fa-bell text-xl"></i>
                            <span class="notification-dot bg-red-500"></span>
                        </button>
                    </div>
                    
                    <!-- Date -->
                    <div class="hidden md:block text-gray-700">
                        <i class="far fa-calendar-alt mr-2"></i>
                        <span id="currentDate"></span>
                    </div>
                </div>
            </header>

            <!-- Dashboard Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto p-6">
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Card 1 -->
                    <div class="dashboard-card bg-white rounded-xl shadow p-6 border-l-4 border-purple-500">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-500 text-sm">Total Residents</p>
                                <p class="text-3xl font-bold mt-2">1,542</p>
                                <p class="text-green-500 text-sm mt-1"><i class="fas fa-arrow-up mr-1"></i> 5.2% from last month</p>
                            </div>
                            <div class="bg-purple-100 p-3 rounded-full">
                                <i class="fas fa-users text-2xl text-purple-600"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="dashboard-card bg-white rounded-xl shadow p-6 border-l-4 border-blue-500">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-500 text-sm">Today's Appointments</p>
                                <p class="text-3xl font-bold mt-2">18</p>
                                <p class="text-blue-500 text-sm mt-1"><i class="fas fa-clock mr-1"></i> 3 pending</p>
                            </div>
                            <div class="bg-blue-100 p-3 rounded-full">
                                <i class="fas fa-calendar-check text-2xl text-blue-600"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="dashboard-card bg-white rounded-xl shadow p-6 border-l-4 border-green-500">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-500 text-sm">Vaccinations Due</p>
                                <p class="text-3xl font-bold mt-2">24</p>
                                <p class="text-red-500 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i> 5 overdue</p>
                            </div>
                            <div class="bg-green-100 p-3 rounded-full">
                                <i class="fas fa-syringe text-2xl text-green-600"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div class="dashboard-card bg-white rounded-xl shadow p-6 border-l-4 border-pink-500">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-500 text-sm">Prenatal Checkups</p>
                                <p class="text-3xl font-bold mt-2">7</p>
                                <p class="text-pink-500 text-sm mt-1"><i class="fas fa-baby mr-1"></i> This week</p>
                            </div>
                            <div class="bg-pink-100 p-3 rounded-full">
                                <i class="fas fa-baby text-2xl text-pink-600"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity & Quick Actions -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                    <!-- Recent Activity -->
                    <div class="lg:col-span-2 bg-white rounded-xl shadow p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h2 class="text-xl font-bold text-gray-800">Recent Activity</h2>
                            <a href="#" class="text-purple-600 hover:text-purple-800 text-sm font-medium">View All</a>
                        </div>
                        
                        <div class="space-y-4">
                            <!-- Activity Item 1 -->
                            <div class="flex items-start p-3 hover:bg-gray-50 rounded-lg">
                                <div class="bg-purple-100 p-2 rounded-full mr-4">
                                    <i class="fas fa-user-plus text-purple-600"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="font-medium">New resident registered</p>
                                    <p class="text-gray-600 text-sm">Maria Santos added to the system</p>
                                    <p class="text-gray-400 text-xs mt-1">10 minutes ago</p>
                                </div>
                                <span class="stat-badge bg-green-100 text-green-800">Completed</span>
                            </div>

                            <!-- Activity Item 2 -->
                            <div class="flex items-start p-3 hover:bg-gray-50 rounded-lg">
                                <div class="bg-blue-100 p-2 rounded-full mr-4">
                                    <i class="fas fa-stethoscope text-blue-600"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="font-medium">Clinic visit recorded</p>
                                    <p class="text-gray-600 text-sm">Juan Dela Cruz - Fever consultation</p>
                                    <p class="text-gray-400 text-xs mt-1">45 minutes ago</p>
                                </div>
                                <span class="stat-badge bg-blue-100 text-blue-800">Medical</span>
                            </div>

                            <!-- Activity Item 3 -->
                            <div class="flex items-start p-3 hover:bg-gray-50 rounded-lg">
                                <div class="bg-green-100 p-2 rounded-full mr-4">
                                    <i class="fas fa-syringe text-green-600"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="font-medium">Vaccination administered</p>
                                    <p class="text-gray-600 text-sm">Flu vaccine - 5 residents</p>
                                    <p class="text-gray-400 text-xs mt-1">2 hours ago</p>
                                </div>
                                <span class="stat-badge bg-green-100 text-green-800">Vaccination</span>
                            </div>

                            <!-- Activity Item 4 -->
                            <div class="flex items-start p-3 hover:bg-gray-50 rounded-lg">
                                <div class="bg-yellow-100 p-2 rounded-full mr-4">
                                    <i class="fas fa-exclamation-triangle text-yellow-600"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="font-medium">Medicine stock alert</p>
                                    <p class="text-gray-600 text-sm">Paracetamol running low (12 remaining)</p>
                                    <p class="text-gray-400 text-xs mt-1">5 hours ago</p>
                                </div>
                                <span class="stat-badge bg-red-100 text-red-800">Alert</span>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="bg-white rounded-xl shadow p-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-6">Quick Actions</h2>
                        
                        <div class="space-y-4">
                            <a href="#" class="flex items-center p-4 bg-purple-50 hover:bg-purple-100 rounded-lg transition duration-200">
                                <div class="bg-purple-600 text-white p-3 rounded-full mr-4">
                                    <i class="fas fa-user-plus"></i>
                                </div>
                                <div>
                                    <p class="font-medium">Add New Resident</p>
                                    <p class="text-gray-600 text-sm">Register a new barangay member</p>
                                </div>
                            </a>

                            <a href="#" class="flex items-center p-4 bg-blue-50 hover:bg-blue-100 rounded-lg transition duration-200">
                                <div class="bg-blue-600 text-white p-3 rounded-full mr-4">
                                    <i class="fas fa-calendar-plus"></i>
                                </div>
                                <div>
                                    <p class="font-medium">Schedule Appointment</p>
                                    <p class="text-gray-600 text-sm">Set clinic visit or checkup</p>
                                </div>
                            </a>

                            <a href="#" class="flex items-center p-4 bg-green-50 hover:bg-green-100 rounded-lg transition duration-200">
                                <div class="bg-green-600 text-white p-3 rounded-full mr-4">
                                    <i class="fas fa-file-medical"></i>
                                </div>
                                <div>
                                    <p class="font-medium">Generate Report</p>
                                    <p class="text-gray-600 text-sm">Create health statistics report</p>
                                </div>
                            </a>

                            <a href="#" class="flex items-center p-4 bg-pink-50 hover:bg-pink-100 rounded-lg transition duration-200">
                                <div class="bg-pink-600 text-white p-3 rounded-full mr-4">
                                    <i class="fas fa-pills"></i>
                                </div>
                                <div>
                                    <p class="font-medium">Inventory Check</p>
                                    <p class="text-gray-600 text-sm">Review medicine & supplies</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Appointments Table -->
                <div class="bg-white rounded-xl shadow p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-bold text-gray-800">Today's Appointments</h2>
                        <a href="#" class="text-purple-600 hover:text-purple-800 text-sm font-medium">View Full Schedule</a>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Resident</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Purpose</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <!-- Appointment 1 -->
                                <tr class="table-row">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">9:00 AM</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="shrink-0 h-10 w-10 bg-blue-100 rounded-full flex items-center justify-center">
                                                <span class="font-bold text-blue-800">J</span>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">Juan Dela Cruz</div>
                                                <div class="text-sm text-gray-500">Age: 45</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">Blood Pressure Check</div>
                                        <div class="text-sm text-gray-500">Follow-up</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="#" class="text-purple-600 hover:text-purple-900 mr-3"><i class="fas fa-eye"></i></a>
                                        <a href="#" class="text-green-600 hover:text-green-900"><i class="fas fa-check"></i></a>
                                    </td>
                                </tr>
                                
                                <!-- Appointment 2 -->
                                <tr class="table-row">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">10:30 AM</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="shrink-0 h-10 w-10 bg-pink-100 rounded-full flex items-center justify-center">
                                                <span class="font-bold text-pink-800">M</span>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">Maria Santos</div>
                                                <div class="text-sm text-gray-500">Age: 28</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">Prenatal Checkup</div>
                                        <div class="text-sm text-gray-500">6 months</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Confirmed</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="#" class="text-purple-600 hover:text-purple-900 mr-3"><i class="fas fa-eye"></i></a>
                                        <a href="#" class="text-green-600 hover:text-green-900"><i class="fas fa-check"></i></a>
                                    </td>
                                </tr>
                                
                                <!-- Appointment 3 -->
                                <tr class="table-row">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">1:15 PM</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="shrink-0 h-10 w-10 bg-green-100 rounded-full flex items-center justify-center">
                                                <span class="font-bold text-green-800">R</span>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">Roberto Lim</div>
                                                <div class="text-sm text-gray-500">Age: 67</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">Diabetes Monitoring</div>
                                        <div class="text-sm text-gray-500">Monthly check</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Completed</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="#" class="text-purple-600 hover:text-purple-900 mr-3"><i class="fas fa-eye"></i></a>
                                        <a href="#" class="text-green-600 hover:text-green-900"><i class="fas fa-check"></i></a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        // Set current date
        const currentDate = new Date();
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        document.getElementById('currentDate').textContent = currentDate.toLocaleDateString('en-US', options);
        
        // Sidebar toggle for mobile
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.toggle('-translate-x-full');
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.querySelector('.sidebar');
            const toggleBtn = document.getElementById('sidebarToggle');
            
            if (window.innerWidth < 768 && 
                !sidebar.contains(event.target) && 
                !toggleBtn.contains(event.target) && 
                !sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.add('-translate-x-full');
            }
        });
        
        // Add active state to clicked nav items
        document.querySelectorAll('nav a').forEach(item => {
            item.addEventListener('click', function() {
                document.querySelectorAll('nav a').forEach(link => {
                    link.classList.remove('bg-purple-700');
                    link.classList.add('hover:bg-gray-800');
                });
                this.classList.add('bg-purple-700');
                this.classList.remove('hover:bg-gray-800');
            });
        });
    </script>
</body>
</html>