<!-- Product Card Component -->
<div class="group flex flex-col gap-4">
    <div class="relative w-full aspect-[4/5] rounded-xl overflow-hidden bg-[#f0ebe9] dark:bg-[#201513]">
        <a href="{{ route('product.show', $product['slug']) }}" class="absolute inset-0 bg-cover bg-center transition-transform duration-700 group-hover:scale-105" 
           style="background-image: url('{{ $product['image'] }}');"></a>
        @if($product['badge'] ?? false)
            <div class="absolute top-3 right-3 bg-white/90 dark:bg-black/60 backdrop-blur px-2 py-1 rounded text-xs font-bold text-text-main dark:text-white">{{ $product['badge'] }}</div>
        @endif
    </div>
    <div class="flex flex-col gap-2">
        <div class="flex justify-between items-start">
            <a href="{{ route('product.show', $product['slug']) }}">
                <h3 class="text-lg font-bold text-text-main dark:text-white group-hover:text-primary transition-colors cursor-pointer">{{ $product['name'] }}</h3>
            </a>
            <p class="text-primary font-bold">Rp {{ number_format($product['price'], 0, ',', '.') }}</p>
        </div>
        <p class="text-sm text-text-sub dark:text-[#bcaaa5] line-clamp-2">{{ $product['description'] }}</p>
        <button class="mt-2 w-full py-3 rounded-lg bg-primary hover:bg-primary/90 text-white font-bold text-sm tracking-wide transition-colors flex items-center justify-center gap-2">
            <span class="material-symbols-outlined text-[18px]">shopping_bag</span>
            Add to Cart
        </button>
    </div>
</div>
