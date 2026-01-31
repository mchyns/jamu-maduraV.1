<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $products = [
        'beras-kencur-premium' => [
            'name' => 'Beras Kencur Premium',
            'slug' => 'beras-kencur-premium',
            'price' => 85000,
            'description' => 'A revitalizing blend of aromatic ginger and rice essence. Perfect for energy and stamina.',
            'long_description' => 'An ancestral elixir reimagined for the modern soul. Crafted from freshly ground organic rice and aromatic Kaempferia galanga, this premium blend warms the body, relieves fatigue, and restores natural vitality.',
            'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuA0u-3vMqsUVDX7cRbeanMrQdT0qIUhph8bgBg9f0wK_sgBowhivYl4f4QGekQOq8uzoTdJWox49-FZdZ_NYwlk2ZU4D00PGCsasFWAFTETvogGCbsVJ7STuKL3IRbSCtqQ2ASRaQAFP2awZ1yUKxZOMAEb7GIJDfnYIpAb4DmXnAQG4tMyOEfPwWvgEz9ZWceglRofh_VFNauJYNxOLg_mC_Q02PnfYz9CU4-TE776hcSa2_cRKNnLA3sMfJdjnC0DOhtYfDFG3w2R',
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
                ['icon' => 'eco', 'name' => 'Raw Ginger'],
                ['icon' => 'grass', 'name' => 'Kaempferia'],
                ['icon' => 'grid_view', 'name' => 'Palm Sugar'],
            ],
            'rating_distribution' => [
                ['stars' => 5, 'count' => 109, 'percent' => 85],
                ['stars' => 4, 'count' => 15, 'percent' => 12],
                ['stars' => 3, 'count' => 4, 'percent' => 3],
                ['stars' => 2, 'count' => 0, 'percent' => 0],
                ['stars' => 1, 'count' => 0, 'percent' => 0],
            ],
            'reviews' => [
                [
                    'name' => 'Siti Rahmawati',
                    'initials' => 'SR',
                    'rating' => 5,
                    'date' => '2 days ago',
                    'comment' => "Absolutely love this Beras Kencur! The taste is so authentic, reminding me of my grandmother's recipe. It really helps with my fatigue after a long day of work. Will definitely order again.",
                    'verified' => true,
                ],
                [
                    'name' => 'Budi Purnomo',
                    'initials' => 'BP',
                    'rating' => 5,
                    'date' => '1 week ago',
                    'comment' => 'Premium quality indeed. The packaging is elegant and secure. The jamu itself feels very fresh and potent. Highly recommended for those looking for natural health boosters.',
                    'verified' => true,
                ],
                [
                    'name' => 'Dewi Anggraeni',
                    'initials' => 'DA',
                    'rating' => 4,
                    'date' => '2 weeks ago',
                    'comment' => 'Great taste, not too sweet which I like. Delivery was a bit slow, but the product quality makes up for it. Perfect for cold rainy days.',
                    'verified' => true,
                ],
            ],
        ],
        'galian-putri-madura' => [
            'name' => 'Galian Putri Madura',
            'slug' => 'galian-putri-madura',
            'price' => 95000,
            'description' => "Traditional secret for women's wellness and beauty. Crafted with premium roots.",
            'long_description' => "A time-honored formula specifically crafted for women's health and radiance. This premium blend combines carefully selected herbs and roots to support hormonal balance, enhance natural beauty from within, and promote overall feminine wellness.",
            'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDafH4NUZirCyav9hmITh5GT2lxSwsv1RyGOtWZJGDt6eSeUbW42TZ4oOCwNYj9oEtOz8HQ8al6eKOTfFZqvYxqbV1JVfxQsOf2OeiwmfzeQZRz9c5Yg-3xmsEQucZCuk4E3TG-HXUXnOG75rTObY5eo4hU1mMzURbimvGRbQP8TEWIvo711ZOAIEnCq8BVlZXScp9KgVaqmXt_m4R21T-sXMLz09GrtPNy9JPA-NrYKjhMFJx2yVfP1qHCMBHG6zXjLH-H-MLvzX9J',
            'badge' => null,
            'rating' => 4.8,
            'reviews_count' => 96,
            'benefits' => [
                ['icon' => 'favorite', 'title' => 'Kesehatan Wanita', 'description' => 'Supports feminine wellness naturally.'],
                ['icon' => 'spa', 'title' => 'Kecantikan Alami', 'description' => 'Enhances natural radiance from within.'],
                ['icon' => 'healing', 'title' => 'Keseimbangan Hormon', 'description' => 'Helps maintain hormonal balance.'],
                ['icon' => 'energy_savings_leaf', 'title' => 'Vitalitas', 'description' => 'Boosts energy and vitality.'],
            ],
            'ingredients' => [
                ['icon' => 'eco', 'name' => 'Galangal'],
                ['icon' => 'grass', 'name' => 'Turmeric'],
                ['icon' => 'water_drop', 'name' => 'Tamarind'],
            ],
            'reviews' => [],
        ],
        'kunir-asem-royal' => [
            'name' => 'Kunir Asem Royal',
            'slug' => 'kunir-asem-royal',
            'price' => 75000,
            'description' => 'Refreshing turmeric and tamarind blend. Detoxify and refresh your body naturally.',
            'long_description' => 'A royal recipe combining the powerful benefits of turmeric with the refreshing tartness of tamarind. This traditional Indonesian wellness drink helps detoxify the body, support digestion, and provide natural anti-inflammatory benefits.',
            'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuB6Gh4SIxxrQQA9uH1ANaSyP6pgfEjItP5TUlW11QLAb22iuCQhbJJckc6qLtYZtxACMj2U35bGV0jhhK2mwV7ZTeujBGvsQLybYC7zixQMN2v28BAdjkhH0qlTAWeR7A61nBHIuZFx0Jnf-dQcNL_P5FC9WemadQFXqWZSzdW0GHeUusCp3YXcD7cF0icf4l6AwUmwdlFOecQbKbiDTFC3IjPdK1GUCUoY7g-nGgjNUhgOWB76KsHK0CQLAfWX0JQH-c0Gd83n39Jb',
            'badge' => null,
            'rating' => 4.7,
            'reviews_count' => 84,
            'benefits' => [
                ['icon' => 'recycling', 'title' => 'Detoksifikasi', 'description' => 'Cleanses and purifies the body.'],
                ['icon' => 'local_fire_department', 'title' => 'Anti-Inflamasi', 'description' => 'Natural anti-inflammatory properties.'],
                ['icon' => 'gastroenterology', 'title' => 'Pencernaan', 'description' => 'Supports healthy digestion.'],
                ['icon' => 'ac_unit', 'title' => 'Menyegarkan', 'description' => 'Cool and refreshing taste.'],
            ],
            'ingredients' => [
                ['icon' => 'local_florist', 'name' => 'Turmeric'],
                ['icon' => 'water_drop', 'name' => 'Tamarind'],
                ['icon' => 'grid_view', 'name' => 'Palm Sugar'],
            ],
            'reviews' => [],
        ],
    ];

    public function index()
    {
        $products = array_values($this->products);
        return view('products.index', compact('products'));
    }

    public function show($slug)
    {
        $product = $this->products[$slug] ?? null;

        if (!$product) {
            abort(404);
        }

        return view('products.show', compact('product'));
    }
}
