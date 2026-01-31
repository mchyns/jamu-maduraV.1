@extends('layouts.app')

@section('title', 'Manfaat Jamu - Jamu Madura')

@section('content')
    <!-- Hero Section -->
    <section class="px-4 py-16 md:px-10 lg:px-20">
        <div class="max-w-4xl mx-auto text-center space-y-6">
            <span class="text-primary font-bold tracking-widest text-sm uppercase">Health Benefits</span>
            <h1 class="text-4xl md:text-5xl font-extrabold text-text-main dark:text-white leading-tight">
                Manfaat Jamu Tradisional
            </h1>
            <p class="text-text-sub dark:text-[#d0b8b2] text-lg leading-relaxed">
                Discover the natural healing properties of our traditional herbal remedies, backed by centuries of wisdom and modern research.
            </p>
        </div>
    </section>

    <!-- Benefits Grid -->
    <section class="px-4 pb-16 md:px-10 lg:px-20">
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Benefit 1 -->
            <div class="p-8 rounded-2xl bg-surface-light dark:bg-surface-dark border border-[#e6d5d1] dark:border-[#3a2a26]">
                <div class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center mb-6 text-primary">
                    <span class="material-symbols-outlined text-[28px]">bolt</span>
                </div>
                <h3 class="text-xl font-bold text-text-main dark:text-white mb-3">Meningkatkan Energi & Stamina</h3>
                <p class="text-text-sub dark:text-[#bcaaa5] leading-relaxed">
                    Jamu seperti Beras Kencur mengandung senyawa alami yang membantu meningkatkan energi dan daya tahan tubuh. Cocok dikonsumsi sebelum beraktivitas atau setelah merasa lelah.
                </p>
            </div>

            <!-- Benefit 2 -->
            <div class="p-8 rounded-2xl bg-surface-light dark:bg-surface-dark border border-[#e6d5d1] dark:border-[#3a2a26]">
                <div class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center mb-6 text-primary">
                    <span class="material-symbols-outlined text-[28px]">shield</span>
                </div>
                <h3 class="text-xl font-bold text-text-main dark:text-white mb-3">Memperkuat Sistem Imun</h3>
                <p class="text-text-sub dark:text-[#bcaaa5] leading-relaxed">
                    Kunyit, jahe, dan bahan alami lainnya kaya akan antioksidan dan senyawa anti-inflamasi yang membantu memperkuat sistem kekebalan tubuh secara alami.
                </p>
            </div>

            <!-- Benefit 3 -->
            <div class="p-8 rounded-2xl bg-surface-light dark:bg-surface-dark border border-[#e6d5d1] dark:border-[#3a2a26]">
                <div class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center mb-6 text-primary">
                    <span class="material-symbols-outlined text-[28px]">gastroenterology</span>
                </div>
                <h3 class="text-xl font-bold text-text-main dark:text-white mb-3">Menyehatkan Pencernaan</h3>
                <p class="text-text-sub dark:text-[#bcaaa5] leading-relaxed">
                    Banyak jamu tradisional dirancang untuk melancarkan pencernaan, meredakan mual, dan membantu penyerapan nutrisi yang lebih baik.
                </p>
            </div>

            <!-- Benefit 4 -->
            <div class="p-8 rounded-2xl bg-surface-light dark:bg-surface-dark border border-[#e6d5d1] dark:border-[#3a2a26]">
                <div class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center mb-6 text-primary">
                    <span class="material-symbols-outlined text-[28px]">spa</span>
                </div>
                <h3 class="text-xl font-bold text-text-main dark:text-white mb-3">Kecantikan dari Dalam</h3>
                <p class="text-text-sub dark:text-[#bcaaa5] leading-relaxed">
                    Jamu khusus wanita seperti Galian Putri mengandung bahan yang membantu menjaga kesehatan kulit, rambut, dan keseimbangan hormonal secara alami.
                </p>
            </div>

            <!-- Benefit 5 -->
            <div class="p-8 rounded-2xl bg-surface-light dark:bg-surface-dark border border-[#e6d5d1] dark:border-[#3a2a26]">
                <div class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center mb-6 text-primary">
                    <span class="material-symbols-outlined text-[28px]">self_improvement</span>
                </div>
                <h3 class="text-xl font-bold text-text-main dark:text-white mb-3">Relaksasi & Ketenangan</h3>
                <p class="text-text-sub dark:text-[#bcaaa5] leading-relaxed">
                    Beberapa jamu memiliki efek menenangkan yang membantu mengurangi stres dan meningkatkan kualitas tidur tanpa efek samping seperti obat kimia.
                </p>
            </div>

            <!-- Benefit 6 -->
            <div class="p-8 rounded-2xl bg-surface-light dark:bg-surface-dark border border-[#e6d5d1] dark:border-[#3a2a26]">
                <div class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center mb-6 text-primary">
                    <span class="material-symbols-outlined text-[28px]">recycling</span>
                </div>
                <h3 class="text-xl font-bold text-text-main dark:text-white mb-3">Detoksifikasi Alami</h3>
                <p class="text-text-sub dark:text-[#bcaaa5] leading-relaxed">
                    Kunir Asem dan jamu sejenis membantu membersihkan racun dari dalam tubuh, menyegarkan, dan mengembalikan keseimbangan tubuh secara alami.
                </p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="px-4 py-16 md:px-10 lg:px-20 bg-surface-light dark:bg-surface-dark">
        <div class="max-w-4xl mx-auto text-center space-y-6">
            <h2 class="text-3xl md:text-4xl font-extrabold text-text-main dark:text-white">Mulai Perjalanan Sehat Anda</h2>
            <p class="text-text-sub dark:text-[#d0b8b2] text-lg">
                Konsultasikan kebutuhan kesehatan Anda dengan tim kami untuk rekomendasi jamu yang tepat.
            </p>
            <div class="flex flex-wrap gap-4 justify-center">
                <a href="{{ route('catalog') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-primary hover:bg-primary/90 text-white rounded-lg font-bold text-lg transition-all">
                    Lihat Produk
                    <span class="material-symbols-outlined">arrow_forward</span>
                </a>
                <button class="inline-flex items-center gap-2 px-8 py-4 border-2 border-primary text-primary hover:bg-primary hover:text-white rounded-lg font-bold text-lg transition-all">
                    Konsultasi Gratis
                    <span class="material-symbols-outlined">chat</span>
                </button>
            </div>
        </div>
    </section>
@endsection
