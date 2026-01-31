@extends('layouts.admin')

@section('title', 'Dashboard - Jamu Madura Admin')
@section('page-title', 'Dashboard Overview')

@section('content')
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1 -->
        <div class="bg-white p-5 rounded-xl border border-[#e6d5d1] shadow-sm flex flex-col gap-1">
            <div class="flex justify-between items-start">
                <div class="p-2 bg-green-50 rounded-lg text-green-700">
                    <span class="material-symbols-outlined">payments</span>
                </div>
                <span class="text-xs font-bold text-green-700 bg-green-100 px-2 py-0.5 rounded-full">+12%</span>
            </div>
            <p class="text-gray-500 text-sm font-medium mt-3">Total Revenue</p>
            <h3 class="text-2xl font-bold text-[#1b110e]">Rp {{ number_format($stats['revenue'] ?? 12450000, 0, ',', '.') }}</h3>
        </div>

        <!-- Card 2 -->
        <div class="bg-white p-5 rounded-xl border border-[#e6d5d1] shadow-sm flex flex-col gap-1">
            <div class="flex justify-between items-start">
                <div class="p-2 bg-orange-50 rounded-lg text-orange-700">
                    <span class="material-symbols-outlined">shopping_cart</span>
                </div>
                <span class="text-xs font-bold text-green-700 bg-green-100 px-2 py-0.5 rounded-full">+5%</span>
            </div>
            <p class="text-gray-500 text-sm font-medium mt-3">New Orders</p>
            <h3 class="text-2xl font-bold text-[#1b110e]">{{ $stats['new_orders'] ?? 14 }}</h3>
        </div>

        <!-- Card 3 -->
        <div class="bg-white p-5 rounded-xl border border-[#e6d5d1] shadow-sm flex flex-col gap-1">
            <div class="flex justify-between items-start">
                <div class="p-2 bg-blue-50 rounded-lg text-blue-700">
                    <span class="material-symbols-outlined">groups</span>
                </div>
                <span class="text-xs font-bold text-green-700 bg-green-100 px-2 py-0.5 rounded-full">+2%</span>
            </div>
            <p class="text-gray-500 text-sm font-medium mt-3">Active Customers</p>
            <h3 class="text-2xl font-bold text-[#1b110e]">{{ $stats['customers'] ?? 850 }}</h3>
        </div>

        <!-- Card 4 -->
        <div class="bg-white p-5 rounded-xl border border-[#e6d5d1] shadow-sm flex flex-col gap-1">
            <div class="flex justify-between items-start">
                <div class="p-2 bg-red-50 rounded-lg text-primary">
                    <span class="material-symbols-outlined">warning</span>
                </div>
                <span class="text-xs font-bold text-red-700 bg-red-100 px-2 py-0.5 rounded-full">Alert</span>
            </div>
            <p class="text-gray-500 text-sm font-medium mt-3">Low Stock Items</p>
            <h3 class="text-2xl font-bold text-[#1b110e]">{{ $stats['low_stock'] ?? 3 }}</h3>
        </div>
    </div>

    <!-- Charts & Widgets Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 h-auto lg:h-[400px]">
        <!-- Main Chart -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-[#e6d5d1] shadow-sm p-6 flex flex-col">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-lg font-bold text-[#1b110e]">Monthly Sales Performance</h3>
                    <p class="text-sm text-gray-500">Revenue trend for {{ date('Y') }}</p>
                </div>
                <select class="bg-[#f3eae8] border-none rounded-lg text-sm py-1.5 px-3 text-[#1b110e] focus:ring-0 cursor-pointer">
                    <option>Last 6 Months</option>
                    <option>Last 12 Months</option>
                    <option>This Year</option>
                </select>
            </div>

            <!-- Chart Area -->
            <div class="flex-1 w-full relative">
                <svg class="w-full h-full" viewBox="0 0 800 300" preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="gradient" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#E6A15C" stop-opacity="0.3"></stop>
                            <stop offset="100%" stop-color="#E6A15C" stop-opacity="0"></stop>
                        </linearGradient>
                    </defs>
                    <!-- Grid lines -->
                    <line x1="0" y1="250" x2="800" y2="250" stroke="#f3eae8" stroke-width="1"></line>
                    <line x1="0" y1="175" x2="800" y2="175" stroke="#f3eae8" stroke-width="1"></line>
                    <line x1="0" y1="100" x2="800" y2="100" stroke="#f3eae8" stroke-width="1"></line>
                    <line x1="0" y1="25" x2="800" y2="25" stroke="#f3eae8" stroke-width="1"></line>
                    <!-- Chart Path -->
                    <path d="M0,250 C100,240 150,150 200,180 C250,210 300,100 400,120 C500,140 550,60 600,80 C650,100 700,40 800,20" fill="none" stroke="#E6A15C" stroke-width="3" stroke-linecap="round"></path>
                    <path d="M0,250 C100,240 150,150 200,180 C250,210 300,100 400,120 C500,140 550,60 600,80 C650,100 700,40 800,20 V300 H0 Z" fill="url(#gradient)" stroke="none"></path>
                    <!-- Olive Line -->
                    <path d="M0,220 C120,220 180,190 240,200 C300,210 360,160 420,170 C480,180 540,140 600,150 C660,160 720,100 800,90" fill="none" stroke="#808000" stroke-width="2" stroke-dasharray="5,5" stroke-opacity="0.6"></path>
                </svg>
                <!-- Tooltip -->
                <div class="absolute top-[20%] left-[72%] bg-[#1b110e] text-white text-xs py-1 px-2 rounded pointer-events-none transform -translate-x-1/2 -translate-y-full mb-2">
                    Rp 8.450.000
                    <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 translate-y-1/2 w-2 h-2 bg-[#1b110e] rotate-45"></div>
                </div>
                <div class="absolute top-[25%] left-[72%] w-3 h-3 bg-white border-2 border-[#E6A15C] rounded-full transform -translate-x-1/2"></div>
            </div>

            <!-- X Axis Labels -->
            <div class="flex justify-between text-xs text-gray-500 mt-4 px-2">
                <span>Jan</span>
                <span>Feb</span>
                <span>Mar</span>
                <span>Apr</span>
                <span>May</span>
                <span>Jun</span>
                <span>Jul</span>
                <span>Aug</span>
            </div>
        </div>

        <!-- Low Stock Widget -->
        <div class="lg:col-span-1 bg-white rounded-xl border border-[#e6d5d1] shadow-sm p-6 flex flex-col">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-[#1b110e]">Low Stock Alerts</h3>
                <a href="{{ route('admin.inventory') }}" class="text-sm text-primary font-bold hover:underline">View Inventory</a>
            </div>
            <div class="flex-1 overflow-y-auto pr-2 space-y-3">
                @foreach($lowStockItems ?? [
                    ['name' => 'Red Ginger (Jahe Merah)', 'remaining' => '2.5 kg', 'urgency' => 'high', 'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCo0ungkIJfN_euBgcVWS-xS3jBcwJlHRp0riANUVm0z6HhgaNwAm7jtaHFWQREeEL_GhHjSLXUvckxGbxfoIIuQWpw5HoMMPhrG_hdm91exRSuimhI95k95dHueH6_8KIWmVdKIyPSbwnoueFgp4QsvOWek9YZAUB-2TpTikaSRhBnPIcnSFS35kiTP6bCEhgj9JHor-j-llOuP9ASXF_2GIHw8mG-Re2Ng4UgS4IilOTZQNxutce-xBaSAO56WBnzUQ0FkvxIfHNo'],
                    ['name' => 'Turmeric Powder', 'remaining' => '5 pks', 'urgency' => 'medium', 'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDT2CdZ3exbUVRlLxYFxlfPw6kJRoKDB_gRihEKRHTpdhrk4-VxTuiyceYJGioe0J-dWpokgPMLCUALy574siagZQnAA6iZVjbruFANbbtPF2aMiFK2y-OJn7uqPcKgLq6lyqNerpnjuRIhAgYmE16zfdzvVuB-de1lmaeKzuymJ1sYzjbxrmralzoiIJNnkWE0H_OLCkEjUjD7XfnjqV6BTIKCAzJGm7LY-Rz3Pxigp7f3gcfgLnA19_FRuNkaVdDIy_I72a-Spb8p'],
                    ['name' => 'Raw Forest Honey', 'remaining' => '12 btls', 'urgency' => 'low', 'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBxKEmWfcwHO-pTFoSegetcQj6XWJPF8GIRQJChsmXiKbqtvHpCBW3OEw2-vfXe9ddiT_JSZkLtAope6oiCRq-GGj5DCnbtdsj5-vKxAQBHjeDXh65TcjCsQ1-1d-_nCxqKUElPR7HscMi4yjwgLszIUlWYgQmITAJpTkaCTl5BF7agAsqfy2P73XoBKf-Ua33-wxknu6gKMuAHB8UY_yBmdEZU91jYYgsorv-Zdnq_Cg94MftWL6S0pPHrdLDXhWr99f2MbwAkXktq'],
                ] as $item)
                <div class="flex gap-3 items-center p-3 rounded-lg border {{ $item['urgency'] === 'high' ? 'border-red-100 bg-red-50/50' : ($item['urgency'] === 'medium' ? 'border-orange-100 bg-orange-50/30' : 'border-gray-100 bg-gray-50') }}">
                    <div class="w-12 h-12 rounded-lg bg-gray-100 flex-shrink-0 bg-cover bg-center" style="background-image: url('{{ $item['image'] }}');"></div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-[#1b110e] truncate">{{ $item['name'] }}</p>
                        <p class="text-xs text-gray-500">Remaining: <span class="{{ $item['urgency'] === 'high' ? 'text-red-600' : ($item['urgency'] === 'medium' ? 'text-orange-600' : 'text-gray-700') }} font-bold">{{ $item['remaining'] }}</span></p>
                    </div>
                    <button class="p-2 text-primary hover:bg-white rounded-lg transition-colors" title="Restock">
                        <span class="material-symbols-outlined text-[20px]">add_shopping_cart</span>
                    </button>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Recent Orders Table -->
    @include('admin.partials.orders-table', ['orders' => $recentOrders ?? []])
@endsection
