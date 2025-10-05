<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MutationRequest;
use App\Models\Stock;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Warehouse;
use App\Models\Item;
use App\Models\MutationDetail;

class MutationRequestController extends Controller
{
    public function index()
    {
        $userWarehouseId = Auth::user()->warehouse_id;

        // Ambil semua request yang melibatkan gudang user
        $mutations = MutationRequest::with(['sourceWarehouse', 'destinationWarehouse', 'requester'])
            ->where(function ($query) use ($userWarehouseId) {
                $query->where('source_warehouse_id', $userWarehouseId)
                      ->orWhere('destination_warehouse_id', $userWarehouseId);
            })
            ->latest('request_date') // Urutkan berdasarkan tanggal permintaan
            ->get();
    
        return view('mutations.index', compact('mutations'));
    }

    public function show(MutationRequest $mutation)
    {
        // Pastikan user hanya bisa melihat mutasi yang relevan
        abort_if(
            $mutation->source_warehouse_id != Auth::user()->warehouse_id &&
            $mutation->destination_warehouse_id != Auth::user()->warehouse_id,
            403
        );

        return view('mutations.show', compact('mutation'));
    }

    public function create()
    {
        // Ambil daftar gudang lain (bukan gudang user saat ini) sebagai tujuan
        $warehouses = Warehouse::where('id', '!=', Auth::user()->warehouse_id)->get();
        
        // Ambil semua item yang ada di sistem
        $items = Item::orderBy('name')->get();

        return view('mutations.create', compact('warehouses', 'items'));
    }

    /**
     * Menyimpan permintaan mutasi baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'source_warehouse_id' => 'required|exists:warehouses,id',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        // Pastikan tidak meminta ke gudang sendiri
        if ($request->source_warehouse_id == Auth::user()->warehouse_id) {
            return redirect()->back()->with('error', 'Anda tidak bisa meminta barang dari gudang Anda sendiri.');
        }

        DB::beginTransaction();
        try {
            // 2. Buat record utama di mutation_requests
            $mutation = MutationRequest::create([
                'request_number' => 'MUT-' . now()->format('YmdHis'), // Membuat nomor unik
                'source_warehouse_id' => $request->source_warehouse_id,
                'destination_warehouse_id' => Auth::user()->warehouse_id, // Gudang tujuan adalah gudang user
                'requester_id' => Auth::id(),
                'request_date' => now(),
                'status' => 'PENDING',
                'notes' => $request->notes,
            ]);

            // 3. Loop dan simpan detail barang yang diminta
            foreach ($request->items as $item) {
                MutationDetail::create([
                    'mutation_request_id' => $mutation->id,
                    'item_id' => $item['id'],
                    'quantity_requested' => $item['quantity'],
                ]);
            }

            DB::commit();
            return redirect()->route('mutations.index')->with('success', 'Permintaan mutasi berhasil dibuat.');

        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            return redirect()->back()->with('error', 'Gagal membuat permintaan: ' . $e->getMessage())->withInput();
        }
    }


    public function ship(MutationRequest $mutation)
    {
        // 1. Validasi: Hanya user dari gudang asal yang bisa mengirim
        abort_if($mutation->source_warehouse_id != Auth::user()->warehouse_id, 403, 'Anda tidak berhak mengirim dari gudang ini.');
        // 2. Validasi: Hanya bisa dikirim jika status PENDING
        abort_if($mutation->status != 'PENDING', 422, 'Permintaan ini sudah diproses.');

        DB::beginTransaction();
        try {
            foreach ($mutation->details as $detail) {
                $stock = Stock::where('warehouse_id', $mutation->source_warehouse_id)
                              ->where('item_id', $detail->item_id)
                              ->first();

                // Cek ketersediaan stok
                if (!$stock || $stock->quantity < $detail->quantity_requested) {
                    throw new \Exception('Stok untuk item ' . $detail->item->name . ' tidak mencukupi.');
                }

                // Kurangi stok gudang asal
                $stock->decrement('quantity', $detail->quantity_requested);

                // Update jumlah yang dikirim
                $detail->update(['quantity_shipped' => $detail->quantity_requested]);
            }

            // Update status mutasi
            $mutation->update([
                'status' => 'SHIPPED',
                'approver_id' => Auth::id(),
                'shipped_at' => now(),
            ]);

            DB::commit();
            return redirect()->route('mutations.show', $mutation)->with('success', 'Barang berhasil dikirim.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal mengirim barang: ' . $e->getMessage());
        }
    }

    public function receive(MutationRequest $mutation)
    {
        // 1. Validasi: Hanya user dari gudang tujuan yang bisa menerima
        abort_if($mutation->destination_warehouse_id != Auth::user()->warehouse_id, 403, 'Anda tidak berhak menerima di gudang ini.');
        // 2. Validasi: Hanya bisa diterima jika status SHIPPED
        abort_if($mutation->status != 'SHIPPED', 422, 'Barang ini belum dikirim atau sudah diterima.');

        DB::beginTransaction();
        try {
            foreach ($mutation->details as $detail) {
                // Tambah atau buat record stok baru di gudang tujuan
                $stock = Stock::firstOrCreate(
                    ['warehouse_id' => $mutation->destination_warehouse_id, 'item_id' => $detail->item_id],
                    ['quantity' => 0]
                );

                $stock->increment('quantity', $detail->quantity_shipped);

                // Update jumlah yang diterima
                $detail->update(['quantity_received' => $detail->quantity_shipped]);
            }

            // Update status mutasi
            $mutation->update([
                'status' => 'RECEIVED',
                'receiver_id' => Auth::id(),
                'received_at' => now(),
            ]);

            DB::commit();
            return redirect()->route('mutations.show', $mutation)->with('success', 'Barang berhasil diterima.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menerima barang: ' . $e->getMessage());
        }
    }
}