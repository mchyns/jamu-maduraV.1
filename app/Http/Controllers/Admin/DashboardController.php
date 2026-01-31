<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'revenue' => 12450000,
            'new_orders' => 14,
            'customers' => 850,
            'low_stock' => 3,
        ];

        $lowStockItems = [
            [
                'name' => 'Red Ginger (Jahe Merah)',
                'remaining' => '2.5 kg',
                'urgency' => 'high',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCo0ungkIJfN_euBgcVWS-xS3jBcwJlHRp0riANUVm0z6HhgaNwAm7jtaHFWQREeEL_GhHjSLXUvckxGbxfoIIuQWpw5HoMMPhrG_hdm91exRSuimhI95k95dHueH6_8KIWmVdKIyPSbwnoueFgp4QsvOWek9YZAUB-2TpTikaSRhBnPIcnSFS35kiTP6bCEhgj9JHor-j-llOuP9ASXF_2GIHw8mG-Re2Ng4UgS4IilOTZQNxutce-xBaSAO56WBnzUQ0FkvxIfHNo',
            ],
            [
                'name' => 'Turmeric Powder',
                'remaining' => '5 pks',
                'urgency' => 'medium',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDT2CdZ3exbUVRlLxYFxlfPw6kJRoKDB_gRihEKRHTpdhrk4-VxTuiyceYJGioe0J-dWpokgPMLCUALy574siagZQnAA6iZVjbruFANbbtPF2aMiFK2y-OJn7uqPcKgLq6lyqNerpnjuRIhAgYmE16zfdzvVuB-de1lmaeKzuymJ1sYzjbxrmralzoiIJNnkWE0H_OLCkEjUjD7XfnjqV6BTIKCAzJGm7LY-Rz3Pxigp7f3gcfgLnA19_FRuNkaVdDIy_I72a-Spb8p',
            ],
            [
                'name' => 'Raw Forest Honey',
                'remaining' => '12 btls',
                'urgency' => 'low',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBxKEmWfcwHO-pTFoSegetcQj6XWJPF8GIRQJChsmXiKbqtvHpCBW3OEw2-vfXe9ddiT_JSZkLtAope6oiCRq-GGj5DCnbtdsj5-vKxAQBHjeDXh65TcjCsQ1-1d-_nCxqKUElPR7HscMi4yjwgLszIUlWYgQmITAJpTkaCTl5BF7agAsqfy2P73XoBKf-Ua33-wxknu6gKMuAHB8UY_yBmdEZU91jYYgsorv-Zdnq_Cg94MftWL6S0pPHrdLDXhWr99f2MbwAkXktq',
            ],
        ];

        $recentOrders = [
            ['id' => 'ORD-7352', 'customer' => 'Budi Santoso', 'initials' => 'BS', 'product' => 'Jamu Kunyit Asam Bundle', 'date' => 'Oct 24, 2023', 'amount' => 450000, 'status' => 'processing', 'avatar' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAECo7v97-je4qVPjmHm3yj6V2Wbh4GbxkAdgO4eFBbY9p_sTdmXsnuyv5Q9rO2dJtnDC1p_E5N7Iy7vsbaq4dZWAwc7UpnY_fTyG5YSDvfif_sdRUUBlOxACX14LOIZFodc1HjgEUJ-TN1n1fASBo1OrsCtRkqYTajhGFLR07kxsfwSkwkyQsLoM9PaRdg13VzbramDPSaaU_4aMvtrdDM1-cHLt31p-33CJm7FGZ5503mbOd0WAYANL_PbalweDUjZqpcsW1epLJJ'],
            ['id' => 'ORD-7351', 'customer' => 'Sari Wijaya', 'initials' => 'SW', 'product' => 'Premium Ginger Extract', 'date' => 'Oct 24, 2023', 'amount' => 225000, 'status' => 'completed', 'avatar' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCfRfMcsYIGROO3FoA-Hf1fpDqHxb9ppuqXOwyMif5__zf--OPjTBPf1zyWtvEd2rOsZUKNhEwZD9XMDjRZaY3L7b4NZqutHJKvbDU1PvnB3R_oRAunre7zRf6n7y6D_TrLSPLefwCTIMzpCarKzp0sYjqN-dgNoFF_jNZtNFGT4NTLmx-Bldgi4fZ6qFd0ZB2Vubt9hLKI6AO_ug7AS7c1xRPz8MDGd23Y067YuJsK9-b-Rml5vv56m0HKdLpbe1-40y9ukQ2RtEy9'],
            ['id' => 'ORD-7350', 'customer' => 'Dewi Kartika', 'initials' => 'DK', 'product' => 'Herbal Slimming Tea', 'date' => 'Oct 23, 2023', 'amount' => 350000, 'status' => 'completed', 'avatar' => null],
            ['id' => 'ORD-7349', 'customer' => 'Ahmad Rizky', 'initials' => 'AR', 'product' => 'Traditional Galangal Root', 'date' => 'Oct 23, 2023', 'amount' => 180000, 'status' => 'cancelled', 'avatar' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuD20H4fpOT2uQCf3wvhzCUBgIuA54QBfiLgmcXHy4TXm6oU7HpjIYl8_i6zjuKxERr3YCqJTEfWJaKwY6SlPKgbqNsCcjWP3Om6VBfZmpL1v4iDukzRHbfZDsXi4IxKiGAwg72HNraK38S1P62WBKkEMVrZ2CoaJ-d0kRNi_Wm-8ksidP2xC-NDpEl8_WzgPdw_EjFtkp-l20n6LotNpcxSG8u1MbercGTzJ-tJHlr6IgHWA4JMgKvRYXXHgE6YN8e0BYmNYDJeCyay'],
        ];
        $totalOrders = 24;

        return view('admin.dashboard', compact('stats', 'lowStockItems', 'recentOrders', 'totalOrders'));
    }

    public function orders()
    {
        return view('admin.orders');
    }

    public function inventory()
    {
        return view('admin.inventory');
    }

    public function customers()
    {
        return view('admin.customers');
    }

    public function reports()
    {
        return view('admin.reports');
    }

    public function settings()
    {
        return view('admin.settings');
    }
}
