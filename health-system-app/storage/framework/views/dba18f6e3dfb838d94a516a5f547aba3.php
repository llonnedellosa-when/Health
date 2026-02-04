

<?php $__env->startSection('title', 'Inventory Management'); ?>

<?php $__env->startSection('content'); ?>
<div x-data="inventoryData()">
    <!-- Page Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Inventory Management</h1>
            <p class="text-gray-600">Manage medical supplies and equipment</p>
        </div>
        <div class="flex space-x-3">
            <button @click="showAddItemModal()" 
                    class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg flex items-center">
                <i class="fas fa-plus mr-2"></i> Add Item
            </button>
            <button @click="showRestockModal()" 
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center">
                <i class="fas fa-cart-plus mr-2"></i> Restock
            </button>
        </div>
    </div>

    <!-- Low Stock Alert -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($lowStockItems->count() > 0): ?>
    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
        <div class="flex items-center">
            <i class="fas fa-exclamation-triangle text-red-500 text-xl mr-3"></i>
            <div>
                <p class="font-medium text-red-800">Low Stock Alert</p>
                <p class="text-red-700 text-sm">
                    <?php echo e($lowStockItems->count()); ?> items are below minimum stock level
                </p>
            </div>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Inventory Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-lg shadow">
            <p class="text-sm font-medium text-gray-600">Total Items</p>
            <p class="text-2xl font-bold text-gray-900"><?php echo e($inventoryStats['total_items']); ?></p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <p class="text-sm font-medium text-gray-600">Total Value</p>
            <p class="text-2xl font-bold text-gray-900">₱<?php echo e(number_format($inventoryStats['total_value'], 2)); ?></p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <p class="text-sm font-medium text-gray-600">Low Stock Items</p>
            <p class="text-2xl font-bold text-gray-900"><?php echo e($inventoryStats['low_stock']); ?></p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <p class="text-sm font-medium text-gray-600">Out of Stock</p>
            <p class="text-2xl font-bold text-gray-900"><?php echo e($inventoryStats['out_of_stock']); ?></p>
        </div>
    </div>

    <!-- Inventory Table -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-4 border-b">
            <form method="GET" action="<?php echo e(route('inventory.index')); ?>" class="md:flex md:items-center md:space-x-4">
                <div class="relative flex-1 mb-4 md:mb-0">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>" 
                           placeholder="Search items..." 
                           class="pl-10 pr-4 py-2 w-full border rounded-lg">
                </div>
                <select name="category" class="border rounded-lg px-3 py-2 mb-4 md:mb-0">
                    <option value="">All Categories</option>
                    <option value="medicine" <?php echo e(request('category') == 'medicine' ? 'selected' : ''); ?>>Medicine</option>
                    <option value="vaccine" <?php echo e(request('category') == 'vaccine' ? 'selected' : ''); ?>>Vaccine</option>
                    <option value="supplies" <?php echo e(request('category') == 'supplies' ? 'selected' : ''); ?>>Supplies</option>
                    <option value="equipment" <?php echo e(request('category') == 'equipment' ? 'selected' : ''); ?>>Equipment</option>
                </select>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                    Filter
                </button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Item Code
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Item Name
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Category
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Stock
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Unit Price
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $inventory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            <?php echo e($item->item_code); ?>

                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900"><?php echo e($item->item_name); ?></div>
                            <div class="text-sm text-gray-500"><?php echo e($item->brand); ?></div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                <?php echo e($item->category == 'medicine' ? 'bg-blue-100 text-blue-800' : 
                                   ($item->category == 'vaccine' ? 'bg-green-100 text-green-800' : 
                                   ($item->category == 'supplies' ? 'bg-yellow-100 text-yellow-800' : 'bg-purple-100 text-purple-800'))); ?>">
                                <?php echo e(ucfirst($item->category)); ?>

                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900"><?php echo e($item->current_stock); ?> <?php echo e($item->unit); ?></div>
                            <div class="text-xs text-gray-500">Min: <?php echo e($item->minimum_stock); ?></div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ₱<?php echo e(number_format($item->unit_price, 2)); ?>

                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <?php
                                $status = $item->current_stock == 0 ? 'out_of_stock' : 
                                         ($item->current_stock < $item->minimum_stock ? 'low_stock' : 'in_stock');
                                $statusClass = $status == 'in_stock' ? 'bg-green-100 text-green-800' : 
                                             ($status == 'low_stock' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800');
                                $statusText = $status == 'in_stock' ? 'In Stock' : 
                                            ($status == 'low_stock' ? 'Low Stock' : 'Out of Stock');
                            ?>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo e($statusClass); ?>">
                                <?php echo e($statusText); ?>

                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <button @click="restockItem(<?php echo e($item->id); ?>)" 
                                    class="text-green-600 hover:text-green-900 mr-3">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                            <a href="<?php echo e(route('inventory.edit', $item)); ?>" 
                               class="text-blue-600 hover:text-blue-900 mr-3">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="<?php echo e(route('inventory.destroy', $item)); ?>" method="POST" 
                                  class="inline" onsubmit="return confirm('Are you sure?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="text-red-600 hover:text-red-900">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($inventory->hasPages()): ?>
        <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
            <?php echo e($inventory->links()); ?>

        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function inventoryData() {
    return {
        showAddItemModal() {
            // Show modal for adding new item
            // You can use Alpine.js modal or fetch a modal blade template
            window.location.href = '<?php echo e(route("inventory.create")); ?>';
        },
        
        showRestockModal() {
            // Show restock modal
            // Implement restock modal logic
            alert('Restock modal would open here');
        },
        
        restockItem(itemId) {
            // Quick restock action
            const quantity = prompt('Enter quantity to add:');
            if (quantity && !isNaN(quantity) && quantity > 0) {
                fetch(`/inventory/${itemId}/restock`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ quantity: parseInt(quantity) })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                });
            }
        }
    }
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\leo dellosa\Desktop\LLONNE\Health\health-system-app\resources\views/inventory/index.blade.php ENDPATH**/ ?>