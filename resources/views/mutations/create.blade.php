<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Buat Permintaan Mutasi Baru
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if ($errors->any())
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                            <strong class="font-bold">Gagal Menyimpan! Periksa kembali isian Anda.</strong>
                            <ul class="mt-3 list-disc list-inside text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <form action="{{ route('mutations.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="source_warehouse_id" class="block font-medium text-sm text-gray-700">Minta Barang Dari Gudang</label>
                            <select name="source_warehouse_id" id="source_warehouse_id" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                                <option value="">Pilih Gudang Asal</option>
                                @foreach ($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <h3 class="text-lg font-semibold mb-2">Detail Barang</h3>
                            <div id="item-list"></div>
                            <button type="button" id="add-item" class="mt-2 text-sm text-indigo-600 hover:text-indigo-900">+ Tambah Barang</button>
                        </div>
                        <div class="mb-4">
                            <label for="notes" class="block font-medium text-sm text-gray-700">Catatan (Opsional)</label>
                            <textarea name="notes" id="notes" rows="3" class="block mt-1 w-full rounded-md shadow-sm border-gray-300"></textarea>
                        </div>
                        <div class="flex items-center justify-end mt-4">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                Kirim Permintaan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const addItemButton = document.getElementById('add-item');
            const itemList = document.getElementById('item-list');
            let itemIndex = 0;
            const itemsJson = @json($items);
            function createItemRow() {
                const itemRow = document.createElement('div');
                itemRow.classList.add('flex', 'items-center', 'space-x-2', 'mb-2');
                itemRow.innerHTML = `
                    <select name="items[${itemIndex}][id]" class="w-1/2 rounded-md shadow-sm border-gray-300" required>
                        <option value="">Pilih Item</option>
                        ${itemsJson.map(item => `<option value="${item.id}">${item.name}</option>`).join('')}
                    </select>
                    <input type="number" name="items[${itemIndex}][quantity]" placeholder="Jumlah" class="w-1/4 rounded-md shadow-sm border-gray-300" required min="1">
                    <button type="button" class="remove-item text-red-500 hover:text-red-700">Hapus</button>
                `;
                itemList.appendChild(itemRow);
                itemIndex++;
                itemRow.querySelector('.remove-item').addEventListener('click', function() {
                    itemRow.remove();
                });
            }
            addItemButton.addEventListener('click', createItemRow);
            createItemRow();
        });
    </script>
</x-app-layout>