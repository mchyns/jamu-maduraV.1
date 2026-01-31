@extends('layouts.app')

@section('title', 'Tentang Kami - Jamu Madura')

@section('content')
    <!-- Hero Section -->
    <section class="px-4 py-16 md:px-10 lg:px-20">
        <div class="text-center space-y-6 max-w-3xl mx-auto">
            <span class="text-primary font-bold tracking-widest text-sm uppercase">Our Story</span>
            <h1 class="text-4xl md:text-5xl font-extrabold text-text-main dark:text-white">Tentang Jamu Madura</h1>
            <p class="text-text-sub dark:text-[#d0b8b2] text-lg leading-relaxed">
                Warisan turun-temurun dari Pulau Madura, kami menghadirkan ramuan tradisional berkhasiat tinggi dengan standar kualitas modern.
            </p>
        </div>
    </section>

    <!-- Story Section -->
    <section class="px-4 py-16 md:px-10 lg:px-20 bg-surface-light dark:bg-surface-dark">
        <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="aspect-[4/3] rounded-2xl overflow-hidden bg-cover bg-center" 
                 style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBr-M0es0bECNdE6ulcV5nutgBsegt63lZxWlSszksZW7vedrg4PkqDZ9lfzJ9kXUe7OIet4n4QXF_I1hWHTll283tjhhd9NepXLlx9gWBwx7nlysmY0O6aNFO7kPR_NUGbWZ0qZPCeEmfhPeixUsJMzdncQV0ZBBLAlTXGuwc4Te5Aa1OhftWOKAGvDMrxDJ6XQkjuMVs6K54Y6vdg4xHfU_dwLYddB5tSU7r1sbag58mOFfJFhBV3ccgZJIWiIB4rfcac28EKq_ox');">
            </div>
            <div class="space-y-6">
                <h2 class="text-3xl font-extrabold text-text-main dark:text-white">Tradisi yang Hidup Sejak Generasi</h2>
                <p class="text-text-sub dark:text-[#d0b8b2] leading-relaxed">
                    Bermula dari dapur nenek moyang di Pulau Madura, resep jamu kami telah diwariskan selama lebih dari 100 tahun. Setiap ramuan dibuat dengan penuh cinta dan pengetahuan mendalam tentang khasiat rempah-rempah Indonesia.
                </p>
                <p class="text-text-sub dark:text-[#d0b8b2] leading-relaxed">
                    Kami percaya bahwa kesehatan sejati berasal dari alam. Itulah mengapa kami berkomitmen untuk menggunakan bahan-bahan organik berkualitas tinggi yang dipanen langsung dari petani lokal Madura.
                </p>
                <div class="grid grid-cols-3 gap-6 pt-6">
                    <div class="text-center">
                        <span class="text-4xl font-extrabold text-primary">100+</span>
                        <p class="text-sm text-text-sub dark:text-[#bcaaa5] mt-1">Tahun Tradisi</p>
                    </div>
                    <div class="text-center">
                        <span class="text-4xl font-extrabold text-primary">50+</span>
                        <p class="text-sm text-text-sub dark:text-[#bcaaa5] mt-1">Produk Jamu</p>
                    </div>
                    <div class="text-center">
                        <span class="text-4xl font-extrabold text-primary">10K+</span>
                        <p class="text-sm text-text-sub dark:text-[#bcaaa5] mt-1">Pelanggan Setia</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="px-4 py-16 md:px-10 lg:px-20">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-extrabold text-text-main dark:text-white">Nilai-Nilai Kami</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            <div class="p-8 rounded-xl bg-surface-light dark:bg-surface-dark border border-[#e6d5d1] dark:border-[#3a2a26] text-center">
                <div class="w-16 h-16 bg-[#fff1ee] dark:bg-[#3d221d] rounded-full flex items-center justify-center mb-6 mx-auto text-primary">
                    <span class="material-symbols-outlined text-3xl">eco</span>
                </div>
                <h3 class="font-bold text-xl mb-3 dark:text-white">100% Alami</h3>
                <p class="text-text-sub dark:text-[#bcaaa5]">Tanpa bahan pengawet, pewarna, atau perasa buatan. Murni dari alam untuk kesehatan optimal.</p>
            </div>
            <div class="p-8 rounded-xl bg-surface-light dark:bg-surface-dark border border-[#e6d5d1] dark:border-[#3a2a26] text-center">
                <div class="w-16 h-16 bg-[#fff1ee] dark:bg-[#3d221d] rounded-full flex items-center justify-center mb-6 mx-auto text-primary">
                    <span class="material-symbols-outlined text-3xl">verified</span>
                </div>
                <h3 class="font-bold text-xl mb-3 dark:text-white">Teruji Kualitas</h3>
                <p class="text-text-sub dark:text-[#bcaaa5]">Setiap batch produk melalui pengujian ketat untuk memastikan khasiat dan keamanan.</p>
            </div>
            <div class="p-8 rounded-xl bg-surface-light dark:bg-surface-dark border border-[#e6d5d1] dark:border-[#3a2a26] text-center">
                <div class="w-16 h-16 bg-[#fff1ee] dark:bg-[#3d221d] rounded-full flex items-center justify-center mb-6 mx-auto text-primary">
                    <span class="material-symbols-outlined text-3xl">handshake</span>
                </div>
                <h3 class="font-bold text-xl mb-3 dark:text-white">Mendukung Lokal</h3>
                <p class="text-text-sub dark:text-[#bcaaa5]">Bermitra dengan petani lokal Madura untuk bahan baku terbaik dan pemberdayaan masyarakat.</p>
            </div>
        </div>
    </section>
@endsection
