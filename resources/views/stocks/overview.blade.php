<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Laporan Stok Global
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p class="mb-4">Halaman ini menampilkan jumlah stok fisik di setiap gudang, stok yang sedang dalam perjalanan, dan total keseluruhan.</p>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 border">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider border-r">Nama Item</th>
                                    
                                    @foreach ($warehouses as $warehouse)
                                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-600 uppercase tracking-wider border-r">{{ $warehouse->name }}</th>
                                    @endforeach
                                    
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-600 uppercase tracking-wider border-r bg-yellow-50">Dalam Perjalanan 🚚</th>
                                    
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-600 uppercase tracking-wider bg-gray-200">Total Stok</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($items as $item)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap border-r">
                                            <div class="text-sm font-medium text-gray-900">{{ $item->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $item->sku }}</div>
                                        </td>
                                        
                                        @foreach ($warehouses as $warehouse)
                                            @php
                                                $stock = $item->stocks->firstWhere('warehouse_id', $warehouse->id);
                                            @endphp
                                            <td class="px-6 py-4 whitespace-nowrap text-center border-r">
                                                <span class="text-sm font-semibold">{{ $stock ? $stock->quantity : 0 }}</span>
                                            </td>
                                        @endforeach

                                        @php
                                            $inTransitStock = $inTransitStocks[$item->id] ?? 0;
                                        @endphp
                                        <td class="px-6 py-4 whitespace-nowrap text-center border-r bg-yellow-50">
                                            <span class="text-sm font-semibold text-yellow-800">{{ $inTransitStock }}</span>
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap text-center bg-gray-50">
                                            @php
                                                $physicalStock = $item->stocks->sum('quantity');
                                                $grandTotal = $physicalStock + $inTransitStock;
                                            @endphp
                                            <span class="text-sm font-bold text-blue-600">{{ $grandTotal }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ 3 + $warehouses->count() }}" class="px-6 py-4 text-center">Tidak ada data item.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>