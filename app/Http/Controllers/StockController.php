<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Warehouse;
use App\Models\MutationDetail; // <-- 1. Tambahkan model ini
use Illuminate\Support\Facades\DB; // <-- 2. Tambahkan ini

class StockController extends Controller
{
    /**
     * Menampilkan laporan stok keseluruhan di semua gudang.
     */
    public function overview()
    {
        // Ambil semua gudang (tidak berubah)
        $warehouses = Warehouse::orderBy('name')->get();

        // Ambil semua item beserta stok fisiknya (tidak berubah)
        $items = Item::with('stocks.warehouse')->orderBy('name')->get();

        // 3. (BARU) Ambil data stok yang sedang dalam perjalanan (status SHIPPED)
        $inTransitStocks = MutationDetail::query()
            ->whereHas('mutationRequest', function ($query) {
                $query->where('status', 'SHIPPED');
            })
            ->select('item_id', DB::raw('SUM(quantity_shipped) as total_shipped'))
            ->groupBy('item_id')
            ->pluck('total_shipped', 'item_id'); // Hasilnya: [item_id => jumlah_dikirim]

        // 4. Kirim semua data (termasuk data in-transit) ke view
        return view('stocks.overview', compact('items', 'warehouses', 'inTransitStocks'));
    }
}