<div class="bg-white rounded-xl border border-[#e6d5d1] shadow-sm flex flex-col mb-8">
    <div class="px-6 py-5 border-b border-[#f3eae8] flex justify-between items-center">
        <h3 class="text-lg font-bold text-[#1b110e]">Recent Orders</h3>
        <div class="flex gap-2">
            <button class="flex items-center gap-2 px-3 py-1.5 text-sm font-medium text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">
                <span class="material-symbols-outlined text-[18px]">filter_list</span>
                Filter
            </button>
            <button class="flex items-center gap-2 px-3 py-1.5 text-sm font-medium text-white bg-[#1b110e] rounded-lg hover:bg-gray-800">
                <span class="material-symbols-outlined text-[18px]">download</span>
                Export
            </button>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#fbf9f8] text-gray-500 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-semibold">Order ID</th>
                    <th class="px-6 py-4 font-semibold">Customer</th>
                    <th class="px-6 py-4 font-semibold">Product</th>
                    <th class="px-6 py-4 font-semibold">Date</th>
                    <th class="px-6 py-4 font-semibold">Amount</th>
                    <th class="px-6 py-4 font-semibold">Status</th>
                    <th class="px-6 py-4 font-semibold text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#f3eae8]">
                @forelse($orders as $order)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 text-sm font-medium text-[#1b110e]">#{{ $order['id'] }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            @if($order['avatar'] ?? false)
                                <div class="w-8 h-8 rounded-full bg-gray-200 bg-cover bg-center" style="background-image: url('{{ $order['avatar'] }}');"></div>
                            @else
                                <div class="w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 text-xs font-bold">
                                    {{ $order['initials'] ?? strtoupper(substr($order['customer'], 0, 2)) }}
                                </div>
                            @endif
                            <span class="text-sm font-medium text-gray-900">{{ $order['customer'] }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $order['product'] }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $order['date'] }}</td>
                    <td class="px-6 py-4 text-sm font-bold text-[#1b110e]">Rp {{ number_format($order['amount'], 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        @php
                            $statusColors = [
                                'processing' => 'bg-yellow-100 text-yellow-800',
                                'completed' => 'bg-green-100 text-green-800',
                                'cancelled' => 'bg-red-100 text-red-800',
                                'pending' => 'bg-blue-100 text-blue-800',
                            ];
                            $statusClass = $statusColors[$order['status']] ?? 'bg-gray-100 text-gray-800';
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusClass }}">
                            {{ ucfirst($order['status']) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <button class="text-gray-400 hover:text-primary">
                            <span class="material-symbols-outlined">more_vert</span>
                        </button>
                    </td>
                </tr>
                @empty
                <!-- Default sample data -->
                @foreach([
                    ['id' => 'ORD-7352', 'customer' => 'Budi Santoso', 'product' => 'Jamu Kunyit Asam Bundle', 'date' => 'Oct 24, 2023', 'amount' => 450000, 'status' => 'processing', 'avatar' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAECo7v97-je4qVPjmHm3yj6V2Wbh4GbxkAdgO4eFBbY9p_sTdmXsnuyv5Q9rO2dJtnDC1p_E5N7Iy7vsbaq4dZWAwc7UpnY_fTyG5YSDvfif_sdRUUBlOxACX14LOIZFodc1HjgEUJ-TN1n1fASBo1OrsCtRkqYTajhGFLR07kxsfwSkwkyQsLoM9PaRdg13VzbramDPSaaU_4aMvtrdDM1-cHLt31p-33CJm7FGZ5503mbOd0WAYANL_PbalweDUjZqpcsW1epLJJ'],
                    ['id' => 'ORD-7351', 'customer' => 'Sari Wijaya', 'product' => 'Premium Ginger Extract', 'date' => 'Oct 24, 2023', 'amount' => 225000, 'status' => 'completed', 'avatar' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCfRfMcsYIGROO3FoA-Hf1fpDqHxb9ppuqXOwyMif5__zf--OPjTBPf1zyWtvEd2rOsZUKNhEwZD9XMDjRZaY3L7b4NZqutHJKvbDU1PvnB3R_oRAunre7zRf6n7y6D_TrLSPLefwCTIMzpCarKzp0sYjqN-dgNoFF_jNZtNFGT4NTLmx-Bldgi4fZ6qFd0ZB2Vubt9hLKI6AO_ug7AS7c1xRPz8MDGd23Y067YuJsK9-b-Rml5vv56m0HKdLpbe1-40y9ukQ2RtEy9'],
                    ['id' => 'ORD-7350', 'customer' => 'Dewi Kartika', 'product' => 'Herbal Slimming Tea', 'date' => 'Oct 23, 2023', 'amount' => 350000, 'status' => 'completed', 'initials' => 'DK'],
                    ['id' => 'ORD-7349', 'customer' => 'Ahmad Rizky', 'product' => 'Traditional Galangal Root', 'date' => 'Oct 23, 2023', 'amount' => 180000, 'status' => 'cancelled', 'avatar' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuD20H4fpOT2uQCf3wvhzCUBgIuA54QBfiLgmcXHy4TXm6oU7HpjIYl8_i6zjuKxERr3YCqJTEfWJaKwY6SlPKgbqNsCcjWP3Om6VBfZmpL1v4iDukzRHbfZDsXi4IxKiGAwg72HNraK38S1P62WBKkEMVrZ2CoaJ-d0kRNi_Wm-8ksidP2xC-NDpEl8_WzgPdw_EjFtkp-l20n6LotNpcxSG8u1MbercGTzJ-tJHlr6IgHWA4JMgKvRYXXHgE6YN8e0BYmNYDJeCyay'],
                ] as $order)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 text-sm font-medium text-[#1b110e]">#{{ $order['id'] }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            @if(isset($order['avatar']))
                                <div class="w-8 h-8 rounded-full bg-gray-200 bg-cover bg-center" style="background-image: url('{{ $order['avatar'] }}');"></div>
                            @else
                                <div class="w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 text-xs font-bold">
                                    {{ $order['initials'] }}
                                </div>
                            @endif
                            <span class="text-sm font-medium text-gray-900">{{ $order['customer'] }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $order['product'] }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $order['date'] }}</td>
                    <td class="px-6 py-4 text-sm font-bold text-[#1b110e]">Rp {{ number_format($order['amount'], 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        @php
                            $statusColors = [
                                'processing' => 'bg-yellow-100 text-yellow-800',
                                'completed' => 'bg-green-100 text-green-800',
                                'cancelled' => 'bg-red-100 text-red-800',
                            ];
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$order['status']] }}">
                            {{ ucfirst($order['status']) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <button class="text-gray-400 hover:text-primary">
                            <span class="material-symbols-outlined">more_vert</span>
                        </button>
                    </td>
                </tr>
                @endforeach
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="px-6 py-4 border-t border-[#f3eae8] bg-[#fbf9f8] rounded-b-xl flex justify-between items-center">
        <span class="text-sm text-gray-500">Showing {{ count($orders) ?: 4 }} of {{ $totalOrders ?? 24 }} orders</span>
        <div class="flex gap-2">
            <button class="w-8 h-8 flex items-center justify-center rounded border border-gray-300 bg-white text-gray-600 hover:bg-gray-50 disabled:opacity-50">
                <span class="material-symbols-outlined text-[16px]">chevron_left</span>
            </button>
            <button class="w-8 h-8 flex items-center justify-center rounded border border-gray-300 bg-white text-gray-600 hover:bg-gray-50">
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            </button>
        </div>
    </div>
</div>
