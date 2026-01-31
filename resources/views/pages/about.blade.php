@extends('layouts.app')

@section('title', 'Tentang Kami - Jamu Madura')

@section('content')
    <!-- Hero Section -->
    <section class="px-4 py-16 md:px-10 lg:px-20">
        <div class="max-w-4xl mx-auto text-center space-y-6">
            <span class="text-primary font-bold tracking-widest text-sm uppercase">Our Story</span>
            <h1 class="text-4xl md:text-5xl font-extrabold text-text-main dark:text-white leading-tight">
                Preserving the Ancient Art of Indonesian Herbal Healing
            </h1>
            <p class="text-text-sub dark:text-[#d0b8b2] text-lg leading-relaxed">
                For generations, the people of Madura have passed down the sacred knowledge of jamu - traditional herbal remedies that harness nature's healing power. At Jamu Madura, we honor this heritage while bringing these time-tested formulas to the modern world.
            </p>
        </div>
    </section>

    <!-- Image Section -->
    <section class="px-4 pb-16 md:px-10 lg:px-20">
        <div class="max-w-5xl mx-auto">
            <div class="relative rounded-2xl overflow-hidden aspect-[16/9]">
                <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuBr-M0es0bECNdE6ulcV5nutgBsegt63lZxWlSszksZW7vedrg4PkqDZ9lfzJ9kXUe7OIet4n4QXF_I1hWHTll283tjhhd9NepXLlx9gWBwx7nlysmY0O6aNFO7kPR_NUGbWZ0qZPCeEmfhPeixUsJMzdncQV0ZBBLAlTXGuwc4Te5Aa1OhftWOKAGvDMrxDJ6XQkjuMVs6K54Y6vdg4xHfU_dwLYddB5tSU7r1sbag58mOFfJFhBV3ccgZJIWiIB4rfcac28EKq_ox" 
                     alt="Traditional jamu preparation" 
                     class="w-full h-full object-cover">
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="px-4 py-16 md:px-10 lg:px-20 bg-surface-light dark:bg-surface-dark">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-extrabold text-text-main dark:text-white">Our Values</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center space-y-4">
                    <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto text-primary">
                        <span class="material-symbols-outlined text-[32px]">eco</span>
                    </div>
                    <h3 class="text-xl font-bold text-text-main dark:text-white">100% Natural</h3>
                    <p class="text-text-sub dark:text-[#bcaaa5]">All our products are made from organic, locally-sourced ingredients with no artificial additives.</p>
                </div>
                <div class="text-center space-y-4">
                    <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto text-primary">
                        <span class="material-symbols-outlined text-[32px]">diversity_3</span>
                    </div>
                    <h3 class="text-xl font-bold text-text-main dark:text-white">Community First</h3>
                    <p class="text-text-sub dark:text-[#bcaaa5]">We work directly with local farmers and communities in Madura to ensure fair trade practices.</p>
                </div>
                <div class="text-center space-y-4">
                    <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto text-primary">
                        <span class="material-symbols-outlined text-[32px]">history_edu</span>
                    </div>
                    <h3 class="text-xl font-bold text-text-main dark:text-white">Heritage Preserved</h3>
                    <p class="text-text-sub dark:text-[#bcaaa5]">Every recipe is authentic, passed down through generations of traditional healers.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="px-4 py-16 md:px-10 lg:px-20">
        <div class="max-w-4xl mx-auto text-center space-y-6">
            <h2 class="text-3xl md:text-4xl font-extrabold text-text-main dark:text-white">Ready to Experience Traditional Wellness?</h2>
            <p class="text-text-sub dark:text-[#d0b8b2] text-lg">
                Discover the healing power of authentic Indonesian jamu.
            </p>
            <a href="{{ route('catalog') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-primary hover:bg-primary/90 text-white rounded-lg font-bold text-lg transition-all">
                Explore Our Products
                <span class="material-symbols-outlined">arrow_forward</span>
            </a>
        </div>
    </section>
@endsection
