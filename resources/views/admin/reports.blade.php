@extends('layouts.admin')

@section('title', 'Reports - Jamu Madura Admin')
@section('page-title', 'Reports & Analytics')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-[#e6d5d1] shadow-sm p-6">
            <h3 class="text-lg font-bold text-[#1b110e] mb-4">Sales Report</h3>
            <p class="text-gray-500 mb-4">Overview of sales performance</p>
            <div class="h-48 bg-gray-50 rounded-lg flex items-center justify-center text-gray-400">
                <span class="material-symbols-outlined text-4xl">bar_chart</span>
            </div>
        </div>
        
        <div class="bg-white rounded-xl border border-[#e6d5d1] shadow-sm p-6">
            <h3 class="text-lg font-bold text-[#1b110e] mb-4">Product Performance</h3>
            <p class="text-gray-500 mb-4">Top selling products</p>
            <div class="h-48 bg-gray-50 rounded-lg flex items-center justify-center text-gray-400">
                <span class="material-symbols-outlined text-4xl">pie_chart</span>
            </div>
        </div>
        
        <div class="bg-white rounded-xl border border-[#e6d5d1] shadow-sm p-6">
            <h3 class="text-lg font-bold text-[#1b110e] mb-4">Customer Growth</h3>
            <p class="text-gray-500 mb-4">New customer acquisition</p>
            <div class="h-48 bg-gray-50 rounded-lg flex items-center justify-center text-gray-400">
                <span class="material-symbols-outlined text-4xl">trending_up</span>
            </div>
        </div>
        
        <div class="bg-white rounded-xl border border-[#e6d5d1] shadow-sm p-6">
            <h3 class="text-lg font-bold text-[#1b110e] mb-4">Revenue by Region</h3>
            <p class="text-gray-500 mb-4">Geographic distribution</p>
            <div class="h-48 bg-gray-50 rounded-lg flex items-center justify-center text-gray-400">
                <span class="material-symbols-outlined text-4xl">map</span>
            </div>
        </div>
    </div>
@endsection
