<x-filament-widgets::widget class="filament-dashboard-widget">
    <x-slot name="heading">
        📊 Statistik Penjualan Produk
    </x-slot>

    @php
        $data = $this->getData();
        $salesByProduct = $data['salesByProduct'];
        $totalSales = $data['totalSales'];
        $totalRevenue = $data['totalRevenue'];
        $totalQuantity = $data['totalQuantity'];
        $averageOrderValue = $data['averageOrderValue'];
    @endphp

    <div class="space-y-6">
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-lg p-6 shadow">
                <div class="text-sm font-medium opacity-80">Total Penjualan</div>
                <div class="text-3xl font-bold mt-2">{{ number_format($totalSales) }}</div>
                <div class="text-xs opacity-60 mt-1">transaksi</div>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-green-600 text-white rounded-lg p-6 shadow">
                <div class="text-sm font-medium opacity-80">Total Pendapatan</div>
                <div class="text-3xl font-bold mt-2">Rp {{ number_format($totalRevenue / 1000000, 1) }}M</div>
                <div class="text-xs opacity-60 mt-1">rupiah</div>
            </div>

            <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-lg p-6 shadow">
                <div class="text-sm font-medium opacity-80">Total Quantity</div>
                <div class="text-3xl font-bold mt-2">{{ number_format($totalQuantity) }}</div>
                <div class="text-xs opacity-60 mt-1">unit</div>
            </div>

            <div class="bg-gradient-to-br from-orange-500 to-orange-600 text-white rounded-lg p-6 shadow">
                <div class="text-sm font-medium opacity-80">Rata-rata Order</div>
                <div class="text-3xl font-bold mt-2">Rp {{ number_format($averageOrderValue / 1000000, 1) }}M</div>
                <div class="text-xs opacity-60 mt-1">per transaksi</div>
            </div>
        </div>

        <!-- Sales by Product Table -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Penjualan Per Produk</h3>
            </div>
            <table class="w-full">
                <thead class="bg-gray-100 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-300">Produk</th>
                        <th class="px-6 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">Transaksi</th>
                        <th class="px-6 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">Qty</th>
                        <th class="px-6 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">Total Penjualan</th>
                        <th class="px-6 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">Persentase</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-600">
                    @forelse ($salesByProduct as $sale)
                        @php
                            $percentage = ($sale->total_revenue / $totalRevenue) * 100;
                        @endphp
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-white">
                                {{ $sale->product->name }}
                            </td>
                            <td class="px-6 py-4 text-sm text-right text-gray-600 dark:text-gray-300">
                                {{ number_format($sale->total_transactions) }}
                            </td>
                            <td class="px-6 py-4 text-sm text-right text-gray-600 dark:text-gray-300">
                                {{ number_format($sale->total_quantity) }}
                            </td>
                            <td class="px-6 py-4 text-sm text-right font-semibold text-gray-900 dark:text-white">
                                Rp {{ number_format($sale->total_revenue) }}
                            </td>
                            <td class="px-6 py-4 text-sm text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <div class="w-24 h-2 bg-gray-200 dark:bg-gray-600 rounded-full overflow-hidden">
                                        <div class="h-full bg-blue-500" style="width: {{ $percentage }}%"></div>
                                    </div>
                                    <span class="text-gray-600 dark:text-gray-300">{{ number_format($percentage, 1) }}%</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                                Tidak ada data penjualan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-filament-widgets::widget>
