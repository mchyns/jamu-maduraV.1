@extends('layouts.app')

@section('title', 'Manfaat Jamu - Jamu Madura')

@section('content')
    <!-- Hero Section -->
    <section class="px-4 py-16 md:px-10 lg:px-20">
        <div class="text-center space-y-6 max-w-3xl mx-auto">
            <span class="text-primary font-bold tracking-widest text-sm uppercase">Natural Healing</span>
            <h1 class="text-4xl md:text-5xl font-extrabold text-text-main dark:text-white">Manfaat Jamu Tradisional</h1>
            <p class="text-text-sub dark:text-[#d0b8b2] text-lg leading-relaxed">
                Temukan berbagai khasiat luar biasa dari ramuan herbal tradisional Indonesia yang telah teruji selama berabad-abad.
            </p>
        </div>
    </section>

    <!-- Benefits Grid -->
    <section class="px-4 pb-16 md:px-10 lg:px-20">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach([
                ['icon' => 'bolt', 'title' => 'Meningkatkan Stamina', 'description' => 'Jamu seperti Beras Kencur dan Jahe Merah membantu meningkatkan energi dan daya tahan tubuh secara alami.'],
                ['icon' => 'favorite', 'title' => 'Menjaga Kesehatan Jantung', 'description' => 'Kunyit dan temulawak mengandung antioksidan yang membantu menjaga kesehatan kardiovaskular.'],
                ['icon' => 'spa', 'title' => 'Detoksifikasi Tubuh', 'description' => 'Kunir Asem efektif membantu membersihkan racun dalam tubuh dan melancarkan pencernaan.'],
                ['icon' => 'face', 'title' => 'Kecantikan Kulit', 'description' => 'Galian Putri mengandung bahan-bahan alami yang membantu mencerahkan dan menghaluskan kulit.'],
                ['icon' => 'healing', 'title' => 'Anti-Inflamasi', 'description' => 'Kurkumin dalam kunyit memiliki sifat anti-inflamasi yang membantu mengurangi peradangan.'],
                ['icon' => 'shield', 'title' => 'Meningkatkan Imunitas', 'description' => 'Kombinasi jahe, kunyit, dan madu membantu memperkuat sistem kekebalan tubuh.'],
                ['icon' => 'restaurant', 'title' => 'Menambah Nafsu Makan', 'description' => 'Beras Kencur dan temulawak efektif untuk meningkatkan nafsu makan secara sehat.'],
                ['icon' => 'bedtime', 'title' => 'Kualitas Tidur', 'description' => 'Beberapa ramuan jamu membantu merilekskan tubuh dan meningkatkan kualitas tidur.'],
                ['icon' => 'psychology', 'title' => 'Mengurangi Stres', 'description' => 'Aroma dan khasiat rempah-rempah dalam jamu membantu menenangkan pikiran dan mengurangi kecemasan.'],
            ] as $benefit)
            <div class="p-6 rounded-xl bg-surface-light dark:bg-surface-dark border border-[#e6d5d1] dark:border-[#3a2a26] hover:shadow-lg transition-shadow">
                <div class="w-14 h-14 bg-[#fff1ee] dark:bg-[#3d221d] rounded-full flex items-center justify-center mb-5 text-primary">
                    <span class="material-symbols-outlined text-2xl">{{ $benefit['icon'] }}</span>
                </div>
                <h3 class="font-bold text-lg mb-3 dark:text-white">{{ $benefit['title'] }}</h3>
                <p class="text-text-sub dark:text-[#bcaaa5] text-sm leading-relaxed">{{ $benefit['description'] }}</p>
            </div>
            @endforeach
        </div>
    </section>

    <!-- CTA Section -->
    <section class="px-4 py-16 md:px-10 lg:px-20 bg-primary/5 dark:bg-primary/10">
        <div class="text-center max-w-2xl mx-auto space-y-6">
            <h2 class="text-3xl font-extrabold text-text-main dark:text-white">Mulai Perjalanan Sehat Anda</h2>
            <p class="text-text-sub dark:text-[#d0b8b2]">
                Konsultasikan kebutuhan kesehatan Anda dengan tim ahli kami dan temukan jamu yang tepat untuk Anda.
            </p>
            <a href="{{ route('catalog') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-primary hover:bg-primary/90 text-white rounded-lg font-bold text-lg tracking-wide transition-all shadow-lg">
                Lihat Produk Kami
                <span class="material-symbols-outlined">arrow_forward</span>
            </a>
        </div>
    </section>
@endsection
