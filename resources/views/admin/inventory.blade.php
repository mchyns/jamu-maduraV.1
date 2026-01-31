@extends('layouts.admin')

@section('title', 'Inventory - Jamu Madura Admin')
@section('page-title', 'Inventory Management')

@section('content')
    <div class="bg-white rounded-xl border border-[#e6d5d1] shadow-sm p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-[#1b110e]">All Inventory Items</h3>
            <button class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-primary rounded-lg hover:bg-primary-hover">
                <span class="material-symbols-outlined text-[18px]">add</span>
                Add Item
            </button>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#fbf9f8] text-gray-500 text-xs uppercase tracking-wider">
                        <th class="px-6 py-4 font-semibold">Item</th>
                        <th class="px-6 py-4 font-semibold">SKU</th>
                        <th class="px-6 py-4 font-semibold">Stock</th>
                        <th class="px-6 py-4 font-semibold">Unit</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                        <th class="px-6 py-4 font-semibold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f3eae8]">
                    @foreach([
                        ['name' => 'Red Ginger (Jahe Merah)', 'sku' => 'ING-001', 'stock' => 2.5, 'unit' => 'kg', 'status' => 'low'],
                        ['name' => 'Turmeric Powder', 'sku' => 'ING-002', 'stock' => 5, 'unit' => 'pks', 'status' => 'low'],
                        ['name' => 'Raw Forest Honey', 'sku' => 'ING-003', 'stock' => 12, 'unit' => 'btls', 'status' => 'normal'],
                        ['name' => 'Palm Sugar', 'sku' => 'ING-004', 'stock' => 25, 'unit' => 'kg', 'status' => 'normal'],
                        ['name' => 'Tamarind', 'sku' => 'ING-005', 'stock' => 8, 'unit' => 'kg', 'status' => 'normal'],
                    ] as $item)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-sm font-medium text-[#1b110e]">{{ $item['name'] }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $item['sku'] }}</td>
                        <td class="px-6 py-4 text-sm font-bold text-[#1b110e]">{{ $item['stock'] }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $item['unit'] }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $item['status'] === 'low' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                {{ ucfirst($item['status']) }}
                            </span>
                        </td>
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
