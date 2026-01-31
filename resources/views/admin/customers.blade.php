@extends('layouts.admin')

@section('title', 'Customers - Jamu Madura Admin')
@section('page-title', 'Customer Management')

@section('content')
    <div class="bg-white rounded-xl border border-[#e6d5d1] shadow-sm p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-[#1b110e]">All Customers</h3>
            <div class="flex gap-2">
                <button class="flex items-center gap-2 px-3 py-1.5 text-sm font-medium text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">
                    <span class="material-symbols-outlined text-[18px]">filter_list</span>
                    Filter
                </button>
                <button class="flex items-center gap-2 px-3 py-1.5 text-sm font-medium text-white bg-[#1b110e] rounded-lg hover:bg-gray-800">
                    <span class="material-symbols-outlined text-[18px]">download</span>
                    Export
                </button>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#fbf9f8] text-gray-500 text-xs uppercase tracking-wider">
                        <th class="px-6 py-4 font-semibold">Customer</th>
                        <th class="px-6 py-4 font-semibold">Email</th>
                        <th class="px-6 py-4 font-semibold">Total Orders</th>
                        <th class="px-6 py-4 font-semibold">Total Spent</th>
                        <th class="px-6 py-4 font-semibold">Joined</th>
                        <th class="px-6 py-4 font-semibold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f3eae8]">
                    @foreach([
                        ['name' => 'Budi Santoso', 'email' => 'budi@email.com', 'orders' => 12, 'spent' => 1250000, 'joined' => 'Jan 15, 2023'],
                        ['name' => 'Sari Wijaya', 'email' => 'sari@email.com', 'orders' => 8, 'spent' => 850000, 'joined' => 'Feb 20, 2023'],
                        ['name' => 'Dewi Kartika', 'email' => 'dewi@email.com', 'orders' => 15, 'spent' => 2100000, 'joined' => 'Mar 5, 2023'],
                        ['name' => 'Ahmad Rizky', 'email' => 'ahmad@email.com', 'orders' => 5, 'spent' => 450000, 'joined' => 'Apr 12, 2023'],
                    ] as $customer)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary text-xs font-bold">
                                    {{ strtoupper(substr($customer['name'], 0, 2)) }}
                                </div>
                                <span class="text-sm font-medium text-gray-900">{{ $customer['name'] }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $customer['email'] }}</td>
                        <td class="px-6 py-4 text-sm text-[#1b110e]">{{ $customer['orders'] }}</td>
                        <td class="px-6 py-4 text-sm font-bold text-[#1b110e]">Rp {{ number_format($customer['spent'], 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $customer['joined'] }}</td>
                        <td class="px-6 py-4 text-right">
                            <button class="text-gray-400 hover:text-primary">
                                <span class="material-symbols-outlined">more_vert</span>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
