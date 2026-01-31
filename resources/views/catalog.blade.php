@extends('layouts.app')

@section('title', 'Katalog Produk - Jamu Madura')

@section('content')
    <!-- Page Header -->
    <section class="px-4 py-8 md:px-10 lg:px-20">
        <div class="text-center space-y-4">
            <span class="text-primary font-bold tracking-widest text-sm uppercase">Our Collection</span>
            <h1 class="text-4xl md:text-5xl font-extrabold text-text-main dark:text-white">Katalog Produk</h1>
            <p class="text-text-sub dark:text-[#d0b8b2] text-lg max-w-2xl mx-auto">
                Temukan berbagai pilihan jamu tradisional Madura berkualitas tinggi untuk kesehatan Anda.
            </p>
        </div>
    </section>

    <!-- Filter & Sort -->
    <section class="px-4 md:px-10 lg:px-20 mb-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 p-4 bg-surface-light dark:bg-surface-dark rounded-xl border border-[#e6d5d1] dark:border-[#3a2a26]">
            <div class="flex flex-wrap gap-2">
                <button class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-semibold">Semua</button>
                <button class="px-4 py-2 bg-white dark:bg-[#2a1f1b] text-text-main dark:text-white rounded-lg text-sm font-semibold hover:bg-gray-50 dark:hover:bg-[#3a2a26] border border-[#e6d5d1] dark:border-[#3a2a26]">Stamina</button>
                <button class="px-4 py-2 bg-white dark:bg-[#2a1f1b] text-text-main dark:text-white rounded-lg text-sm font-semibold hover:bg-gray-50 dark:hover:bg-[#3a2a26] border border-[#e6d5d1] dark:border-[#3a2a26]">Kecantikan</button>
                <button class="px-4 py-2 bg-white dark:bg-[#2a1f1b] text-text-main dark:text-white rounded-lg text-sm font-semibold hover:bg-gray-50 dark:hover:bg-[#3a2a26] border border-[#e6d5d1] dark:border-[#3a2a26]">Detox</button>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-sm text-text-sub">Sort by:</span>
                <select class="bg-white dark:bg-[#2a1f1b] border border-[#e6d5d1] dark:border-[#3a2a26] rounded-lg text-sm py-2 px-3 text-text-main dark:text-white focus:ring-primary">
                    <option>Most Popular</option>
                    <option>Price: Low to High</option>
                    <option>Price: High to Low</option>
                    <option>Newest</option>
                </select>
            </div>
        </div>
    </section>

    <!-- Product Grid -->
    <section class="px-4 pb-24 md:px-10 lg:px-20">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @foreach($products as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </section>
@endsection
