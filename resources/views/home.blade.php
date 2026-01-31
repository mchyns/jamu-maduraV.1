@extends('layouts.app')

@section('title', 'Jamu Madura - Warisan Madura, Kesehatan Modern')

@section('content')
    <!-- Hero Section -->
    <section class="p-4 md:p-6 lg:p-10">
        <div class="relative w-full rounded-2xl overflow-hidden min-h-[500px] md:min-h-[600px] flex items-center bg-cover bg-center shadow-xl" 
             style="background-image: linear-gradient(to right, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.3) 50%, rgba(0,0,0,0.1) 100%), url('https://lh3.googleusercontent.com/aida-public/AB6AXuBr-M0es0bECNdE6ulcV5nutgBsegt63lZxWlSszksZW7vedrg4PkqDZ9lfzJ9kXUe7OIet4n4QXF_I1hWHTll283tjhhd9NepXLlx9gWBwx7nlysmY0O6aNFO7kPR_NUGbWZ0qZPCeEmfhPeixUsJMzdncQV0ZBBLAlTXGuwc4Te5Aa1OhftWOKAGvDMrxDJ6XQkjuMVs6K54Y6vdg4xHfU_dwLYddB5tSU7r1sbag58mOFfJFhBV3ccgZJIWiIB4rfcac28EKq_ox');">
            <div class="relative z-10 px-6 md:px-16 max-w-3xl flex flex-col gap-6 items-start">
                <span class="inline-block px-3 py-1 bg-primary/90 text-white text-xs font-bold uppercase tracking-wider rounded-full mb-2">Authentic Indonesian Wellness</span>
                <h1 class="text-white text-5xl md:text-6xl lg:text-7xl font-extrabold leading-[1.1] tracking-tight">
                    Warisan Madura,<br>Kesehatan Modern
                </h1>
                <p class="text-gray-100 text-lg md:text-xl font-medium max-w-xl leading-relaxed">
                    Authentic herbal blends for the modern lifestyle. Experience the ancient wisdom of Indonesian wellness in every bottle.
                </p>
                <a href="{{ route('catalog') }}" class="mt-4 px-8 py-4 bg-primary hover:bg-primary/90 text-white rounded-lg font-bold text-lg tracking-wide transition-all shadow-lg hover:shadow-primary/30 flex items-center gap-2">
                    Shop Collection
                    <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="px-4 py-16 md:px-10 lg:px-20">
        <div class="flex flex-col md:flex-row gap-12 items-start justify-between">
            <div class="md:w-1/3 space-y-4">
                <h2 class="text-3xl md:text-4xl font-extrabold text-text-main dark:text-white leading-tight">
                    Nature's Best <br><span class="text-primary">Ingredients</span>
                </h2>
                <p class="text-text-sub dark:text-[#d0b8b2] text-lg leading-relaxed">
                    Our jamu is crafted from the finest locally sourced spices and herbs, honoring the traditional recipes passed down through generations.
                </p>
                <a href="{{ route('about') }}" class="inline-flex items-center text-primary font-bold hover:underline mt-2">
                    Learn more about our process 
                    <span class="material-symbols-outlined text-[18px] ml-1">arrow_outward</span>
                </a>
            </div>
            <div class="md:w-2/3 grid grid-cols-1 sm:grid-cols-3 gap-6">
                <!-- Feature 1 -->
                <div class="p-6 rounded-xl bg-surface-light dark:bg-surface-dark border border-[#e6d5d1] dark:border-[#3a2a26] shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-[#fff1ee] dark:bg-[#3d221d] rounded-full flex items-center justify-center mb-4 text-primary">
                        <span class="material-symbols-outlined">local_florist</span>
                    </div>
                    <h3 class="font-bold text-lg mb-2 dark:text-white">Organic Turmeric</h3>
                    <p class="text-sm text-text-sub dark:text-[#bcaaa5]">Sourced directly from Madura farmers for potent anti-inflammatory benefits.</p>
                </div>
                <!-- Feature 2 -->
                <div class="p-6 rounded-xl bg-surface-light dark:bg-surface-dark border border-[#e6d5d1] dark:border-[#3a2a26] shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-[#fff1ee] dark:bg-[#3d221d] rounded-full flex items-center justify-center mb-4 text-primary">
                        <span class="material-symbols-outlined">whatshot</span>
                    </div>
                    <h3 class="font-bold text-lg mb-2 dark:text-white">Fresh Ginger</h3>
                    <p class="text-sm text-text-sub dark:text-[#bcaaa5]">Hand-picked red ginger for maximum warmth and digestive health support.</p>
                </div>
                <!-- Feature 3 -->
                <div class="p-6 rounded-xl bg-surface-light dark:bg-surface-dark border border-[#e6d5d1] dark:border-[#3a2a26] shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-[#fff1ee] dark:bg-[#3d221d] rounded-full flex items-center justify-center mb-4 text-primary">
                        <span class="material-symbols-outlined">water_drop</span>
                    </div>
                    <h3 class="font-bold text-lg mb-2 dark:text-white">Raw Honey</h3>
                    <p class="text-sm text-text-sub dark:text-[#bcaaa5]">Pure, unrefined sweetener that boosts immunity naturally without additives.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Headline -->
    <section class="flex justify-center pt-8 pb-4">
        <div class="text-center space-y-2">
            <span class="text-primary font-bold tracking-widest text-sm uppercase">Curated Favorites</span>
            <h2 class="text-4xl font-extrabold text-text-main dark:text-white">Best Sellers</h2>
        </div>
    </section>

    <!-- Product Grid -->
    <section class="px-4 pb-24 md:px-10 lg:px-20">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($products as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </section>
@endsection

@section('chatbot')
    @include('partials.chatbot')
@endsection
