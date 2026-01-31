<header class="h-20 bg-white border-b border-[#f3eae8] flex items-center justify-between px-8 flex-shrink-0">
    <h2 class="text-xl font-bold text-[#1b110e]">@yield('page-title', 'Dashboard Overview')</h2>
    <div class="flex items-center gap-6">
        <!-- Search -->
        <div class="relative hidden md:block">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">search</span>
            <input type="text" class="pl-10 pr-4 py-2 bg-[#f3eae8] border-none rounded-lg text-sm w-64 focus:ring-2 focus:ring-primary/20 placeholder:text-gray-500 text-[#1b110e]" placeholder="Search orders, items...">
        </div>
        
        <!-- Actions -->
        <div class="flex items-center gap-4">
            <button class="relative p-2 text-gray-500 hover:bg-[#f3eae8] rounded-full transition-colors">
                <span class="material-symbols-outlined">notifications</span>
                <span class="absolute top-2 right-2 w-2 h-2 bg-primary rounded-full border border-white"></span>
            </button>
            
            <div class="flex items-center gap-3 pl-4 border-l border-[#f3eae8]">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-[#1b110e]">{{ auth()->user()->name ?? 'Admin User' }}</p>
                    <p class="text-xs text-gray-500">Store Manager</p>
                </div>
                <div class="w-10 h-10 rounded-full bg-cover bg-center border-2 border-[#f3eae8]" 
                     style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAhwuLc5RLqC3aP-97ML84QewUk2uNdAVYSLgIjs_JO4axvw5l9o4td1kT_oJ_tSXxayFaMj1HGc48T3mDHPfsiaxpCJCujE7-QUpHP76PTiN1feKiZ_Rsrf1R2In14XtRDMOyN-sfVzmtfBlAIqLVYhMp8GhDqrEpsdEwbTOcTsPR4Icgx9c8C5ow7PRuefLqlJdyKgTmoQ50YRofpY5BIVUsTAR4TKJHlqBDr19rXbqp6KlIWvdS3sGYwLuZ8j1iwVEDST3il3OCi');">
                </div>
            </div>
        </div>
    </div>
</header>
