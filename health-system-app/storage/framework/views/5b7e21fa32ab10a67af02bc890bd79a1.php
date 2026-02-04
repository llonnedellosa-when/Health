<?php $__env->startSection('content'); ?>
    <div x-data="dashboardData()" x-init="initCharts()">
        <!-- Page Header -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-gray-600">Welcome back, <?php echo e(Auth::user()->name ?? 'Admin'); ?>! Here's what's happening today.</p>
            <div class="mt-2 text-sm text-gray-500">
                Last updated: <?php echo e(now()->format('F j, Y, g:i A')); ?>

            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Residents -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-users text-xl text-purple-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Residents</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo e($stats['total_residents']); ?></p>
                        <p class="text-xs text-gray-500 mt-1">Active: <?php echo e(\App\Models\Resident::where('status', 'active')->count()); ?></p>
                    </div>
                </div>
            </div>

            <!-- Today's Appointments -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-calendar-check text-xl text-blue-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Today's Appointments</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo e($stats['today_appointments']); ?></p>
                        <p class="text-xs text-gray-500 mt-1">
                            Confirmed: <?php echo e(\App\Models\Appointment::whereDate('appointment_date', today())->where('status', 'confirmed')->count()); ?>

                        </p>
                    </div>
                </div>
            </div>

            <!-- Low Stock Items -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="shrink-0">
                        <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-exclamation-triangle text-xl text-red-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Low Stock Items</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo e($stats['low_stock_items']); ?></p>
                        <p class="text-xs text-gray-500 mt-1">
                           <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($lowStockItems) && $lowStockItems->count() > 0): ?>
                                Top item: <?php echo e($lowStockItems->first()->item_name); ?>

                            <?php else: ?>
                                All items in stock
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Pending Vaccinations -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="shrink-0">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-syringe text-xl text-green-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Vaccinations Due</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo e($stats['pending_vaccinations']); ?></p>
                        <p class="text-xs text-gray-500 mt-1">Next 7 days</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Monthly Clinic Visits -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Monthly Clinic Visits (<?php echo e(date('Y')); ?>)</h3>
                    <span class="text-sm text-gray-500">Total: <?php echo e(\App\Models\ClinicVisit::whereYear('visit_date', date('Y'))->count()); ?></span>
                </div>
                <div class="h-64">
                    <canvas id="visitsChart"></canvas>
                </div>
            </div>

            <!-- Age Distribution -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Age Distribution</h3>
                    <span class="text-sm text-gray-500">Total Residents: <?php echo e($stats['total_residents']); ?></span>
                </div>
                <div class="h-64">
                    <canvas id="ageChart"></canvas>
                </div>
                <div class="grid grid-cols-4 gap-4 mt-4 text-center">
                    <div>
                        <p class="text-sm text-gray-600">Children (0-12)</p>
                        <p class="text-lg font-bold text-blue-600"><?php echo e($ageDistribution[0]); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Teens (13-19)</p>
                        <p class="text-lg font-bold text-green-600"><?php echo e($ageDistribution[1]); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Adults (20-59)</p>
                        <p class="text-lg font-bold text-purple-600"><?php echo e($ageDistribution[2]); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Seniors (60+)</p>
                        <p class="text-lg font-bold text-yellow-600"><?php echo e($ageDistribution[3]); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activities & Upcoming Appointments -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Activities -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-900">Recent Activities</h3>
                        <a href="<?php echo e(route('clinic-visits.index')); ?>" class="text-sm text-purple-600 hover:text-purple-500">
                            View All
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($recentActivities) > 0): ?>
                        <div class="space-y-4">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $recentActivities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                <div class="flex items-start">
                                    <div class="shrink-0">
                                        <div class="w-8 h-8 rounded-full flex items-center justify-center <?php echo e($activity['color'] ?? 'bg-gray-100'); ?>">
                                            <i class="fas fa-<?php echo e($activity['icon']); ?> text-sm"></i>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <p class="text-sm font-medium text-gray-900"><?php echo e($activity['title']); ?></p>
                                        <p class="text-sm text-gray-500"><?php echo e($activity['description']); ?></p>
                                        <p class="text-xs text-gray-400 mt-1"><?php echo e($activity['time']); ?></p>
                                    </div>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-gray-500 text-center py-4">No recent activities</p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <!-- Today's Appointments -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-900">Today's Appointments</h3>
                        <a href="<?php echo e(route('appointments.index')); ?>" class="text-sm text-purple-600 hover:text-purple-500">
                            View All
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($todayAppointments->count() > 0): ?>
                        <div class="space-y-4">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $todayAppointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-user text-blue-600"></i>
                                        </div>
                                        <div class="ml-4">
                                            <p class="text-sm font-medium text-gray-900"><?php echo e($appointment->patient_name ?? $appointment->resident->name ?? 'No Name'); ?></p>
                                            <p class="text-sm text-gray-500"><?php echo e($appointment->purpose ?? 'No Purpose'); ?></p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-sm font-medium text-gray-900"><?php echo e($appointment->appointment_time ?? 'No Time'); ?></span>
                                        <span class="ml-2 px-2 py-1 text-xs rounded-full 
                                            <?php echo e($appointment->status === 'confirmed' ? 'bg-green-100 text-green-800' : 
                                               ($appointment->status === 'completed' ? 'bg-blue-100 text-blue-800' : 
                                               ($appointment->status === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800'))); ?>">
                                            <?php echo e(ucfirst($appointment->status ?? 'unknown')); ?>

                                        </span>
                                    </div>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-gray-500 text-center py-4">No appointments for today</p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    
                    <!-- Low Stock Alert -->
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($lowStockItems) && $lowStockItems->count() > 0): ?>
                        <div class="mt-6 p-3 bg-red-50 border border-red-200 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-triangle text-red-500 mr-3"></i>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-red-800">Low Stock Alert</p>
                                    <p class="text-xs text-red-700">
                                        <?php echo e($lowStockItems->count()); ?> items need restocking
                                    </p>
                                </div>
                                <a href="<?php echo e(route('inventory.index')); ?>" class="text-xs text-red-600 hover:text-red-500">
                                    View →
                                </a>
                            </div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>
    </div>

     <?php $__env->startPush('scripts'); ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
    function dashboardData() {
        return {
            initCharts() {
                // Monthly Visits Chart
                const visitsCtx = document.getElementById('visitsChart');
                if (visitsCtx) {
                    const monthlyData = <?php echo json_encode($monthlyData, 15, 512) ?>;
                    new Chart(visitsCtx, {
                        type: 'line',
                        data: {
                            labels: monthlyData.months,
                            datasets: [{
                                label: 'Clinic Visits',
                                data: monthlyData.counts,
                                borderColor: '#8b5cf6',
                                backgroundColor: 'rgba(139, 92, 246, 0.1)',
                                tension: 0.4,
                                fill: true,
                                borderWidth: 2
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: false
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 5
                                    }
                                }
                            }
                        }
                    });
                }

                // Age Distribution Chart
                const ageCtx = document.getElementById('ageChart');
                if (ageCtx) {
                    const ageData = <?php echo json_encode($ageDistribution, 15, 512) ?>;
                    
                    new Chart(ageCtx, {
                        type: 'doughnut',
                        data: {
                            labels: ['Children (0-12)', 'Teens (13-19)', 'Adults (20-59)', 'Seniors (60+)'],
                            datasets: [{
                                data: ageData,
                                backgroundColor: [
                                    '#3b82f6',
                                    '#10b981',
                                    '#8b5cf6',
                                    '#f59e0b'
                                ],
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'bottom'
                                }
                            },
                            cutout: '70%'
                        }
                    });
                }
            }
        }
    }
    </script>
    <?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\leo dellosa\Desktop\LLONNE\Health\health-system-app\resources\views/dashboard/index.blade.php ENDPATH**/ ?>