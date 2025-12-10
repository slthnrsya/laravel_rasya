<x-filament-widgets::widget>
    <x-filament::section>
        <div class="overflow-x-auto">
            <table class="w-full text-sm border-collapse">
                <thead>
                    <tr class="border-b-2 border-gray-300 dark:border-gray-600 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-800 dark:to-gray-700">
                        <th class="px-6 py-4 text-left font-bold text-gray-800 dark:text-gray-200">Nama Produk</th>
                        <th class="px-6 py-4 text-right font-bold text-gray-800 dark:text-gray-200">Harga Unit</th>
                        <th class="px-6 py-4 text-center font-bold text-gray-800 dark:text-gray-200">Transaksi</th>
                        <th class="px-6 py-4 text-center font-bold text-gray-800 dark:text-gray-200">Total Unit</th>
                        <th class="px-6 py-4 text-right font-bold text-gray-800 dark:text-gray-200">Total Penjualan</th>
                        <th class="px-6 py-4 text-center font-bold text-gray-800 dark:text-gray-200">Persentase</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($this->getTableData()['data'] as $index => $row)
                        <tr class="hover:bg-blue-50 dark:hover:bg-gray-800 transition-colors {{ $index % 2 === 0 ? 'bg-white dark:bg-gray-900' : 'bg-gray-50 dark:bg-gray-800/50' }}">
                            <td class="px-6 py-3 text-gray-900 dark:text-gray-100 font-semibold">
                                {{ $row['product_name'] }}
                            </td>
                            <td class="px-6 py-3 text-right text-gray-700 dark:text-gray-300 font-medium">
                                Rp {{ number_format($row['product_price'], 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-3 text-center text-gray-700 dark:text-gray-300">
                                {{ $row['total_transactions'] }}
                            </td>
                            <td class="px-6 py-3 text-center text-gray-700 dark:text-gray-300">
                                {{ $row['total_quantity'] }}
                            </td>
                            <td class="px-6 py-3 text-right text-gray-900 dark:text-gray-100 font-semibold">
                                Rp {{ number_format($row['total_revenue'], 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-3 text-center">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-200">
                                    {{ number_format($row['percentage'], 1, ',', '.') }}%
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                Tidak ada data penjualan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
