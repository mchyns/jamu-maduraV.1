<!-- Reviews Section -->
<section class="max-w-[1300px] mx-auto w-full pt-10 border-t border-[#e5e0dd] dark:border-[#3a2a26] mb-16">
    <div class="flex flex-col md:flex-row gap-12 lg:gap-20">
        <!-- Review Summary -->
        <div class="w-full md:w-1/3 space-y-8">
            <div>
                <h2 class="font-serif text-3xl font-bold text-[#1b110e] dark:text-white mb-2">Ulasan Pelanggan</h2>
                <p class="text-gray-500 dark:text-gray-400">Authentic feedback from our community.</p>
            </div>
            
            <div class="bg-white dark:bg-[#2a1f1b] p-6 rounded-2xl border border-[#e5e0dd] dark:border-[#3a2a26]">
                <div class="flex items-end gap-3 mb-6">
                    <span class="font-serif text-5xl font-bold text-[#1b110e] dark:text-white">{{ $product['rating'] }}</span>
                    <div class="flex flex-col mb-1.5">
                        <div class="flex gap-0.5 text-rating-yellow mb-1">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= floor($product['rating']))
                                    <span class="material-symbols-outlined fill-current text-xl">star</span>
                                @elseif($i - $product['rating'] < 1)
                                    <span class="material-symbols-outlined fill-current text-xl">star_half</span>
                                @else
                                    <span class="material-symbols-outlined text-xl text-gray-300">star</span>
                                @endif
                            @endfor
                        </div>
                        <span class="text-sm text-gray-500 dark:text-gray-400 font-medium">Based on {{ $product['reviews_count'] }} reviews</span>
                    </div>
                </div>
                
                <!-- Rating Distribution -->
                <div class="space-y-3">
                    @foreach($product['rating_distribution'] ?? [['stars' => 5, 'count' => 109, 'percent' => 85], ['stars' => 4, 'count' => 15, 'percent' => 12], ['stars' => 3, 'count' => 4, 'percent' => 3], ['stars' => 2, 'count' => 0, 'percent' => 0], ['stars' => 1, 'count' => 0, 'percent' => 0]] as $dist)
                    <div class="flex items-center gap-3 text-sm">
                        <span class="w-8 font-medium text-gray-600 dark:text-gray-300">{{ $dist['stars'] }} ★</span>
                        <div class="flex-1 h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                            <div class="h-full {{ $dist['percent'] > 0 ? 'bg-rating-yellow' : 'bg-gray-300 dark:bg-gray-600' }} rounded-full" style="width: {{ $dist['percent'] }}%"></div>
                        </div>
                        <span class="w-8 text-right text-gray-400">{{ $dist['count'] }}</span>
                    </div>
                    @endforeach
                </div>
                
                <div class="mt-8 pt-6 border-t border-gray-100 dark:border-white/5">
                    <button class="w-full py-3 border border-secondary-green text-secondary-green hover:bg-secondary-green hover:text-white rounded-lg transition-colors font-medium text-sm tracking-wide uppercase">
                        Write a Review
                    </button>
                </div>
            </div>
        </div>

        <!-- Reviews List -->
        <div class="flex-1">
            <div class="flex items-center justify-between mb-8">
                <h3 class="font-bold text-lg text-[#1b110e] dark:text-white">Latest Reviews</h3>
                <div class="flex items-center gap-2">
                    <label for="sort-reviews" class="text-sm text-gray-500 dark:text-gray-400">Sort by:</label>
                    <select id="sort-reviews" class="bg-transparent border-none text-sm font-semibold text-[#1b110e] dark:text-white focus:ring-0 cursor-pointer py-0 pl-0 pr-8">
                        <option>Most Recent</option>
                        <option>Highest Rating</option>
                        <option>Lowest Rating</option>
                    </select>
                </div>
            </div>

            <div class="space-y-6">
                @foreach($product['reviews'] as $review)
                <div class="border-b border-[#e5e0dd] dark:border-[#3a2a26] pb-6 last:border-0">
                    <div class="flex justify-between items-start mb-3">
                        <div class="flex items-center gap-3">
                            <div class="size-10 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-gray-500 dark:text-gray-300 font-serif font-bold">
                                {{ $review['initials'] }}
                            </div>
                            <div>
                                <h4 class="font-bold text-[#1b110e] dark:text-white text-sm">{{ $review['name'] }}</h4>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <div class="flex text-rating-yellow text-xs">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $review['rating'])
                                                <span class="material-symbols-outlined fill-current text-[16px]">star</span>
                                            @else
                                                <span class="material-symbols-outlined fill-current text-[16px]">star_border</span>
                                            @endif
                                        @endfor
                                    </div>
                                    @if($review['verified'] ?? true)
                                    <span class="text-xs text-secondary-green font-medium flex items-center gap-0.5">
                                        <span class="material-symbols-outlined text-[14px]">verified</span>
                                        Verified Buyer
                                    </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <span class="text-xs text-gray-400 whitespace-nowrap">{{ $review['date'] }}</span>
                    </div>
                    <p class="text-gray-600 dark:text-gray-300 text-sm leading-relaxed">
                        "{{ $review['comment'] }}"
                    </p>
                </div>
                @endforeach
            </div>

            <div class="mt-8 text-center">
                <button class="text-primary font-bold text-sm hover:underline underline-offset-4 decoration-2 transition-all">
                    Load More Reviews
                </button>
            </div>
        </div>
    </div>
</section>
