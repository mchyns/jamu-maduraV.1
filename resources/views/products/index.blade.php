@extends('layouts.app')

@section('title', 'Katalog Produk - Jamu Madura')

@section('content')
    <!-- Page Header -->
    <section class="px-4 pt-10 pb-8 md:px-10 lg:px-20">
        <div class="text-center space-y-4">
            <span class="text-primary font-bold tracking-widest text-sm uppercase">Our Collection</span>
            <h1 class="text-4xl md:text-5xl font-extrabold text-text-main dark:text-white">Katalog Produk</h1>
            <p class="text-text-sub dark:text-[#d0b8b2] text-lg max-w-2xl mx-auto">
                Explore our complete range of traditional herbal remedies, crafted with authentic Madura recipes.
            </p>
        </div>
    </section>

    <!-- Filter Bar -->
    <section class="px-4 pb-8 md:px-10 lg:px-20">
        <div class="flex flex-wrap gap-4 items-center justify-between">
            <div class="flex flex-wrap gap-2">
                <button class="px-4 py-2 bg-primary text-white rounded-full text-sm font-semibold">All Products</button>
                <button class="px-4 py-2 bg-surface-light dark:bg-surface-dark border border-[#e6d5d1] dark:border-[#3a2a26] rounded-full text-sm font-semibold hover:border-primary transition-colors">Best Sellers</button>
                <button class="px-4 py-2 bg-surface-light dark:bg-surface-dark border border-[#e6d5d1] dark:border-[#3a2a26] rounded-full text-sm font-semibold hover:border-primary transition-colors">New Arrivals</button>
                <button class="px-4 py-2 bg-surface-light dark:bg-surface-dark border border-[#e6d5d1] dark:border-[#3a2a26] rounded-full text-sm font-semibold hover:border-primary transition-colors">Gift Sets</button>
            </div>
            <div class="flex items-center gap-2">
                <label class="text-sm text-text-sub">Sort by:</label>
                <select class="bg-surface-light dark:bg-surface-dark border border-[#e6d5d1] dark:border-[#3a2a26] rounded-lg text-sm px-3 py-2 focus:ring-primary">
                    <option>Popular</option>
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
