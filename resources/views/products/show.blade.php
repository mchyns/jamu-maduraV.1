@extends('layouts.app')

@section('title', $product['name'] . ' - Jamu Madura')

@section('content')
<div class="w-full max-w-[1300px] mx-auto px-6 py-8 md:py-12 md:px-10 lg:px-16">
    <!-- Breadcrumb -->
    <nav class="flex text-sm text-gray-500 dark:text-gray-400 mb-8 font-medium">
        <ol class="flex items-center gap-2">
            <li><a class="hover:text-primary transition-colors" href="{{ route('home') }}">Home</a></li>
            <li><span class="material-symbols-outlined text-[16px] text-gray-400">chevron_right</span></li>
            <li><a class="hover:text-primary transition-colors" href="{{ route('catalog') }}">Shop</a></li>
            <li><span class="material-symbols-outlined text-[16px] text-gray-400">chevron_right</span></li>
            <li class="text-secondary-green font-semibold">{{ $product['name'] }}</li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-start mb-24">
        <!-- Product Image -->
        <div class="relative w-full aspect-[4/5] lg:aspect-[3/4] bg-[#f0ebe9] dark:bg-[#2a201d] rounded-2xl overflow-hidden shadow-sm group">
            <div class="absolute inset-0 w-full h-full bg-cover bg-center transition-transform duration-700 group-hover:scale-105" 
                 style="background-image: url('{{ $product['image'] }}');">
                <div class="absolute inset-0 bg-black/10"></div>
            </div>
            <div class="absolute top-6 left-6 flex flex-col gap-2">
                @if($product['badge'] ?? false)
                    <span class="bg-secondary-green text-white text-xs font-bold px-3 py-1.5 rounded-full uppercase tracking-wider shadow-sm">{{ $product['badge'] }}</span>
                @endif
                <span class="bg-white dark:bg-surface-dark text-[#1b110e] dark:text-white text-xs font-bold px-3 py-1.5 rounded-full uppercase tracking-wider shadow-sm">100% Natural</span>
            </div>
        </div>

        <!-- Product Details -->
        <div class="flex flex-col h-full lg:py-4">
            <div class="mb-8 border-b border-[#e5e0dd] dark:border-[#3a2a26] pb-8">
                <h1 class="font-serif text-4xl md:text-5xl font-bold text-[#1b110e] dark:text-white mb-3 leading-tight">
                    {{ $product['name'] }}
                </h1>
                <div class="flex items-center gap-4 mb-5">
                    <span class="text-2xl font-semibold text-primary">Rp {{ number_format($product['price'], 0, ',', '.') }}</span>
                    <div class="h-4 w-px bg-gray-300 dark:bg-gray-700"></div>
                    <div class="flex items-center gap-1">
                        <span class="material-symbols-outlined text-rating-yellow text-[20px] fill-current">star</span>
                        <span class="text-sm font-semibold text-[#1b110e] dark:text-white mt-0.5">{{ $product['rating'] }}</span>
                        <span class="text-sm text-gray-500 dark:text-gray-400 mt-0.5 ml-1">({{ $product['reviews_count'] }} Reviews)</span>
                    </div>
                </div>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed font-light text-lg">
                    {{ $product['long_description'] }}
                </p>
            </div>

            <!-- Add to Cart -->
            <div class="flex flex-col sm:flex-row gap-4 mb-10">
                <div class="flex items-center border border-[#d6cec9] dark:border-[#4a3b36] rounded-xl px-4 h-14 w-full sm:w-32 justify-between bg-white dark:bg-[#2a1f1b]">
                    <button class="qty-btn w-8 h-full flex items-center justify-center text-gray-500 hover:text-primary transition-colors text-xl" data-action="decrease">-</button>
                    <span id="quantity" class="font-semibold text-lg text-[#1b110e] dark:text-white">1</span>
                    <button class="qty-btn w-8 h-full flex items-center justify-center text-gray-500 hover:text-primary transition-colors text-xl" data-action="increase">+</button>
                </div>
                <button class="flex-1 bg-primary hover:bg-[#c94625] text-white h-14 rounded-xl font-bold text-lg shadow-lg shadow-primary/20 hover:shadow-primary/40 transition-all flex items-center justify-center gap-2 transform active:scale-[0.98]">
                    <span class="material-symbols-outlined">shopping_bag</span>
                    Add to Cart
                </button>
                <button class="h-14 w-14 flex items-center justify-center border border-[#d6cec9] dark:border-[#4a3b36] rounded-xl text-gray-400 hover:text-primary hover:border-primary transition-colors bg-white dark:bg-[#2a1f1b]">
                    <span class="material-symbols-outlined">favorite</span>
                </button>
            </div>

            <!-- Benefits -->
            <div class="mb-10">
                <h3 class="font-display font-bold text-lg uppercase tracking-wide text-secondary-green mb-5 flex items-center gap-2">
                    <span class="material-symbols-outlined">temp_preferences_custom</span>
                    Manfaat Alami
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-6 font-display">
                    @foreach($product['benefits'] as $benefit)
                    <div class="flex items-start gap-3 p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">
                        <div class="mt-1 bg-secondary-green/10 text-secondary-green p-1 rounded-full">
                            <span class="material-symbols-outlined text-[20px]">{{ $benefit['icon'] }}</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-[#1b110e] dark:text-white text-sm">{{ $benefit['title'] }}</h4>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">{{ $benefit['description'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Ingredients -->
            <div>
                <h3 class="font-display font-bold text-lg uppercase tracking-wide text-secondary-green mb-5 flex items-center gap-2">
                    <span class="material-symbols-outlined">psychiatry</span>
                    Ingredients
                </h3>
                <div class="flex flex-wrap gap-8">
                    @foreach($product['ingredients'] as $ingredient)
                    <div class="group flex flex-col items-center gap-2">
                        <div class="w-20 h-20 rounded-full bg-[#ebe6e3] dark:bg-[#3a2a26] border-2 border-transparent group-hover:border-secondary-green transition-all overflow-hidden relative flex items-center justify-center shadow-sm">
                            <span class="material-symbols-outlined text-4xl text-[#8d7972] dark:text-[#a89892]">{{ $ingredient['icon'] }}</span>
                        </div>
                        <span class="text-sm font-semibold text-[#1b110e] dark:text-white group-hover:text-secondary-green transition-colors">{{ $ingredient['name'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Reviews Section -->
    @if(isset($product['reviews']) && count($product['reviews']) > 0)
        @include('partials.reviews', ['product' => $product])
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.qty-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const qtyEl = document.getElementById('quantity');
            let qty = parseInt(qtyEl.textContent);
            if (this.dataset.action === 'increase') {
                qty++;
            } else if (this.dataset.action === 'decrease' && qty > 1) {
                qty--;
            }
            qtyEl.textContent = qty;
        });
    });
</script>
@endpush
