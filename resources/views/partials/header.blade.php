<header class="sticky top-0 z-50 bg-background-light/95 dark:bg-background-dark/95 backdrop-blur-md border-b border-[#e6d5d1] dark:border-[#3a2a26]">
    <div class="px-4 md:px-10 py-4 max-w-[1440px] mx-auto flex items-center justify-between">
        <div class="flex items-center gap-3">
            <!-- Logo Icon -->
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="size-8 text-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-[32px]">spa</span>
                </div>
                <h2 class="text-xl font-extrabold tracking-tight dark:text-white">JAMU MADURA</h2>
            </a>
        </div>
        
        <!-- Desktop Nav -->
        <nav class="hidden md:flex items-center gap-8">
            <a class="text-sm font-semibold hover:text-primary transition-colors {{ request()->routeIs('catalog*') ? 'text-primary' : '' }}" href="{{ route('catalog') }}">Katalog</a>
            <a class="text-sm font-semibold hover:text-primary transition-colors {{ request()->routeIs('about') ? 'text-primary' : '' }}" href="{{ route('about') }}">Tentang Kami</a>
            <a class="text-sm font-semibold hover:text-primary transition-colors {{ request()->routeIs('benefits') ? 'text-primary' : '' }}" href="{{ route('benefits') }}">Manfaat</a>
        </nav>
        
        <!-- Actions -->
        <div class="flex items-center gap-4">
            <button class="relative p-2 hover:bg-[#e6d5d1]/30 dark:hover:bg-[#3a2a26]/50 rounded-full transition-colors group">
                <span class="material-symbols-outlined text-[24px]">shopping_cart</span>
                <span class="absolute top-1 right-0 flex h-4 w-4 items-center justify-center rounded-full bg-primary text-[10px] font-bold text-white">2</span>
            </button>
            
            <!-- Mobile Menu Trigger -->
            <button id="mobile-menu-btn" class="md:hidden p-2 hover:bg-[#e6d5d1]/30 dark:hover:bg-[#3a2a26]/50 rounded-full transition-colors">
                <span class="material-symbols-outlined text-[24px]">menu</span>
            </button>
        </div>
    </div>
    
    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden px-4 pb-4">
        <nav class="flex flex-col gap-2">
            <a class="text-sm font-semibold hover:text-primary transition-colors p-2 rounded-lg hover:bg-[#e6d5d1]/30" href="{{ route('catalog') }}">Katalog</a>
            <a class="text-sm font-semibold hover:text-primary transition-colors p-2 rounded-lg hover:bg-[#e6d5d1]/30" href="{{ route('about') }}">Tentang Kami</a>
            <a class="text-sm font-semibold hover:text-primary transition-colors p-2 rounded-lg hover:bg-[#e6d5d1]/30" href="{{ route('benefits') }}">Manfaat</a>
        </nav>
    </div>
</header>

@push('scripts')
<script>
    document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });
</script>
@endpush
