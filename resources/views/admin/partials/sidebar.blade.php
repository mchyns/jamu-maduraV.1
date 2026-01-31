<aside class="w-64 flex-shrink-0 bg-charcoal flex flex-col transition-all duration-300 ease-in-out">
    <div class="h-20 flex items-center px-8 border-b border-gray-800">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center text-white">
                <span class="material-symbols-outlined text-lg">spa</span>
            </div>
            <div class="flex flex-col">
                <h1 class="text-white text-lg font-bold leading-none tracking-wide">Jamu Madura</h1>
                <span class="text-gray-400 text-xs mt-1">Admin Panel</span>
            </div>
        </div>
    </div>
    
    <nav class="flex-1 overflow-y-auto py-6 px-4 flex flex-col gap-2">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-primary text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} group transition-colors">
            <span class="material-symbols-outlined {{ request()->routeIs('admin.dashboard') ? 'filled' : '' }}">dashboard</span>
            <span class="font-medium text-sm">Dashboard</span>
        </a>
        <a href="{{ route('admin.orders') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.orders*') ? 'bg-primary text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} group transition-colors">
            <span class="material-symbols-outlined">shopping_bag</span>
            <span class="font-medium text-sm">Orders</span>
        </a>
        <a href="{{ route('admin.inventory') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.inventory*') ? 'bg-primary text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} group transition-colors">
            <span class="material-symbols-outlined">inventory_2</span>
            <span class="font-medium text-sm">Inventory</span>
        </a>
        <a href="{{ route('admin.customers') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.customers*') ? 'bg-primary text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} group transition-colors">
            <span class="material-symbols-outlined">group</span>
            <span class="font-medium text-sm">Customers</span>
        </a>
        <a href="{{ route('admin.reports') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.reports*') ? 'bg-primary text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} group transition-colors">
            <span class="material-symbols-outlined">bar_chart</span>
            <span class="font-medium text-sm">Reports</span>
        </a>
    </nav>
    
    <div class="p-4 border-t border-gray-800">
        <a href="{{ route('admin.settings') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-400 hover:text-white transition-colors">
            <span class="material-symbols-outlined">settings</span>
            <span class="font-medium text-sm">Settings</span>
        </a>
        <form method="POST" action="{{ route('logout') }}" class="mt-1">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg text-red-400 hover:bg-red-900/20 hover:text-red-300 transition-colors">
                <span class="material-symbols-outlined">logout</span>
                <span class="font-medium text-sm">Logout</span>
            </button>
        </form>
    </div>
</aside>
