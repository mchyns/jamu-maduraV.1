<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    protected $products = [
        [
            'id' => 1,
            'name' => 'Beras Kencur Premium',
            'slug' => 'beras-kencur-premium',
            'price' => 85000,
            'description' => 'A revitalizing blend of aromatic ginger and rice essence. Perfect for energy and stamina.',
            'long_description' => 'An ancestral elixir reimagined for the modern soul. Crafted from freshly ground organic rice and aromatic Kaempferia galanga, this premium blend warms the body, relieves fatigue, and restores natural vitality.',
            'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAhzWsCCziV1BAhLnGysw94Mw5Q-OzwGcwzooLbJIU3GvYPCfeqJt-CcnbXDUbIq27VrKTUC_E3jMDGVbcEDigwfoOM75v29KDjst9yqKf7d0aDXolXKxEviUn_XEgLWTOEph3E3rRm5EiTaEXu9kSdQmV6Py8wgW01Cn7DWHQx8MRiQQX1UlV4Wm2juxUkmDy2BKARGRVdbx52Tc_cNsJYxBKdhNc1Y7C8R6bValOxti9lDzCj0bQqUnlzUBFbzIoyqkU5lf-crt6c',
            'badge' => 'Best Seller',
            'rating' => 4.9,
            'reviews_count' => 128,
            'benefits' => [
                ['icon' => 'bolt', 'title' => 'Meningkatkan Stamina', 'description' => 'Energy booster for daily activities.'],
                ['icon' => 'medical_mask', 'title' => 'Meredakan Batuk', 'description' => 'Soothes throat irritation naturally.'],
                ['icon' => 'restaurant', 'title' => 'Menambah Nafsu Makan', 'description' => 'Helps restore healthy appetite.'],
                ['icon' => 'device_thermostat', 'title' => 'Menghangatkan Tubuh', 'description' => 'Provides comforting internal warmth.'],
            ],
            'ingredients' => [
                ['name' => 'Raw Ginger', 'icon' => 'eco'],
                ['name' => 'Kaempferia', 'icon' => 'grass'],
                ['name' => 'Palm Sugar', 'icon' => 'grid_view'],
            ],
            'reviews' => [
                ['name' => 'Siti Rahmawati', 'initials' => 'SR', 'rating' => 5, 'date' => '2 days ago', 'comment' => 'Absolutely love this Beras Kencur! The taste is so authentic, reminding me of my grandmother\'s recipe.', 'verified' => true],
                ['name' => 'Budi Purnomo', 'initials' => 'BP', 'rating' => 5, 'date' => '1 week ago', 'comment' => 'Premium quality indeed. The packaging is elegant and secure.', 'verified' => true],
                ['name' => 'Dewi Anggraeni', 'initials' => 'DA', 'rating' => 4, 'date' => '2 weeks ago', 'comment' => 'Great taste, not too sweet which I like.', 'verified' => true],
            ],
        ],
        [
            'id' => 2,
            'name' => 'Galian Putri Madura',
            'slug' => 'galian-putri-madura',
            'price' => 95000,
            'description' => 'Traditional secret for women\'s wellness and beauty. Crafted with premium roots.',
            'long_description' => 'A treasured formula passed down through generations of Madurese women. This premium blend combines carefully selected roots and herbs to support feminine wellness.',
            'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDafH4NUZirCyav9hmITh5GT2lxSwsv1RyGOtWZJGDt6eSeUbW42TZ4oOCwNYj9oEtOz8HQ8al6eKOTfFZqvYxqbV1JVfxQsOf2OeiwmfzeQZRz9c5Yg-3xmsEQucZCuk4E3TG-HXUXnOG75rTObY5eo4hU1mMzURbimvGRbQP8TEWIvo711ZOAIEnCq8BVlZXScp9KgVaqmXt_m4R21T-sXMLz09GrtPNy9JPA-NrYKjhMFJx2yVfP1qHCMBHG6zXjLH-H-MLvzX9J',
            'badge' => null,
            'rating' => 4.8,
            'reviews_count' => 95,
            'benefits' => [
                ['icon' => 'face', 'title' => 'Mencerahkan Kulit', 'description' => 'Natural skin brightening.'],
                ['icon' => 'spa', 'title' => 'Kesehatan Wanita', 'description' => 'Supports feminine wellness.'],
                ['icon' => 'self_improvement', 'title' => 'Keseimbangan Hormon', 'description' => 'Helps balance hormones.'],
                ['icon' => 'energy_savings_leaf', 'title' => 'Anti-Aging Alami', 'description' => 'Natural antioxidant.'],
            ],
            'ingredients' => [
                ['name' => 'Temulawak', 'icon' => 'eco'],
                ['name' => 'Kunyit', 'icon' => 'grass'],
                ['name' => 'Kencur', 'icon' => 'spa'],
            ],
            'reviews' => [],
        ],
        [
            'id' => 3,
            'name' => 'Kunir Asem Royal',
            'slug' => 'kunir-asem-royal',
            'price' => 75000,
            'description' => 'Refreshing turmeric and tamarind blend. Detoxify and refresh your body naturally.',
            'long_description' => 'A royal refreshment combining the golden power of turmeric with the tangy sweetness of tamarind.',
            'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuB6Gh4SIxxrQQA9uH1ANaSyP6pgfEjItP5TUlW11QLAb22iuCQhbJJckc6qLtYZtxACMj2U35bGV0jhhK2mwV7ZTeujBGvsQLybYC7zixQMN2v28BAdjkhH0qlTAWeR7A61nBHIuZFx0Jnf-dQcNL_P5FC9WemadQFXqWZSzdW0GHeUusCp3YXcD7cF0icf4l6AwUmwdlFOecQbKbiDTFC3IjPdK1GUCUoY7g-nGgjNUhgOWB76KsHK0CQLAfWX0JQH-c0Gd83n39Jb',
            'badge' => null,
            'rating' => 4.7,
            'reviews_count' => 82,
            'benefits' => [
                ['icon' => 'water_drop', 'title' => 'Detoksifikasi', 'description' => 'Cleanses body from toxins.'],
                ['icon' => 'ac_unit', 'title' => 'Menyegarkan', 'description' => 'Natural refreshing drink.'],
                ['icon' => 'healing', 'title' => 'Anti-Inflamasi', 'description' => 'Reduces inflammation.'],
                ['icon' => 'local_dining', 'title' => 'Melancarkan Pencernaan', 'description' => 'Supports digestion.'],
            ],
            'ingredients' => [
                ['name' => 'Kunyit', 'icon' => 'eco'],
                ['name' => 'Asam Jawa', 'icon' => 'grass'],
                ['name' => 'Gula Aren', 'icon' => 'grid_view'],
            ],
            'reviews' => [],
        ],
    ];

    public function index()
    {
        return view('home', ['products' => $this->products]);
    }

    public function catalog()
    {
        return view('catalog', ['products' => $this->products]);
    }

    public function about()
    {
        return view('about');
    }

    public function benefits()
    {
        return view('benefits');
    }

    public function showProduct($slug)
    {
        $product = collect($this->products)->firstWhere('slug', $slug);
        
        if (!$product) {
            abort(404);
        }

        return view('products.show', ['product' => $product]);
    }
}
