@extends('layouts.admin')

@section('title', 'Settings - Jamu Madura Admin')
@section('page-title', 'Settings')

@section('content')
    <div class="bg-white rounded-xl border border-[#e6d5d1] shadow-sm">
        <div class="p-6 border-b border-[#f3eae8]">
            <h3 class="text-lg font-bold text-[#1b110e]">Store Settings</h3>
            <p class="text-sm text-gray-500 mt-1">Manage your store configuration</p>
        </div>
        
        <div class="p-6 space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Store Name</label>
                <input type="text" value="Jamu Madura" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Store Email</label>
                <input type="email" value="info@jamumadura.com" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Store Phone</label>
                <input type="tel" value="+62 812 3456 7890" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Store Address</label>
                <textarea rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">Jl. Raya Madura No. 123, Pamekasan, Madura, Jawa Timur 69317</textarea>
            </div>
            
            <div class="flex justify-end gap-4 pt-4 border-t border-[#f3eae8]">
                <button class="px-4 py-2 text-sm font-medium text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">
                    Cancel
                </button>
                <button class="px-4 py-2 text-sm font-medium text-white bg-primary rounded-lg hover:bg-primary-hover">
                    Save Changes
                </button>
            </div>
        </div>
    </div>
@endsection
