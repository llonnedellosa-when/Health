<!-- Mobile sidebar backdrop -->
<div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300"
     x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-300"
     x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
     class="lg:hidden fixed inset-0 z-40 bg-gray-600 bg-opacity-75" 
     @click="sidebarOpen = false">
</div>

<!-- Sidebar -->
<div class="lg:hidden fixed inset-y-0 left-0 z-50 w-64 transform transition duration-300 ease-in-out"
     :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
    <div class="flex flex-col h-full bg-gray-900">
        <!-- Sidebar content -->
        @include('partials.sidebar-content')
    </div>
</div>

<!-- Desktop sidebar -->
<div class="hidden lg:flex lg:flex-shrink-0">
    <div class="flex flex-col w-64">
        <div class="flex flex-col flex-grow bg-gray-900 pt-5 pb-4 overflow-y-auto">
            @include('partials.sidebar-content')
        </div>
    </div>
</div>