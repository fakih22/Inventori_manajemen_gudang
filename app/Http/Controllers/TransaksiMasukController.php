<?php

namespace App\Http\Controllers;

use App\Models\TransaksiMasuk;
use App\Models\DetailTransaksiMasuk;
use App\Models\Barang;
use App\Models\Supplier;
use App\Models\Stok;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiMasukController extends Controller
{
    public function index(Request $request)
    {
        $query = TransaksiMasuk::with('supplier', 'user')
            ->withCount('detail');

        if ($request->filled('search')) {
            $query->whereHas('supplier', function ($q) use ($request) {
                $q->where('nama_supplier', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transaksi = $query->orderBy('tanggal_masuk', 'desc')->paginate(15)->withQueryString();

        return view('barang-masuk.index', compact('transaksi'));
    }

    public function create()
    {
        $suppliers = Supplier::all();
        $barangs = Barang::all();
        return view('barang-masuk.create', compact('suppliers', 'barangs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_masuk' => 'required|date',
            'supplier_id' => 'required|exists:supplier,id',
            'items' => 'required|array|min:1',
            'items.*.barang_id' => 'required|exists:barang,id',
            'items.*.jumlah' => 'required|integer|min:1',
            'items.*.harga' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($validated) {
            $transaksi = TransaksiMasuk::create([
                'tanggal_masuk' => $validated['tanggal_masuk'],
                'supplier_id' => $validated['supplier_id'],
                'user_id' => 1,
                'status' => 'aktif',
            ]);

            foreach ($validated['items'] as $item) {
                DetailTransaksiMasuk::create([
                    'transaksi_masuk_id' => $transaksi->id,
                    'barang_id' => $item['barang_id'],
                    'jumlah' => $item['jumlah'],
                    'harga' => $item['harga'],
                ]);

                // Update stok
                $stok = Stok::where('barang_id', $item['barang_id'])->first();
                if ($stok) {
                    $stok->update(['stok_akhir' => $stok->stok_akhir + $item['jumlah']]);
                }
            }

            AuditLog::catat(1, "Menambah transaksi masuk #TM-{$transaksi->id}");
        });

        return redirect()->route('barang-masuk.index')->with('success', 'Transaksi masuk berhasil ditambahkan!');
    }

    public function show(TransaksiMasuk $transaksiMasuk)
    {
        $transaksiMasuk->load('supplier', 'user', 'detail.barang');
        return view('barang-masuk.show', compact('transaksiMasuk'));
    }

    public function cancel(TransaksiMasuk $transaksiMasuk, Request $request)
    {
        $request->validate([
            'keterangan_batal' => 'required|string',
        ]);

        DB::transaction(function () use ($transaksiMasuk, $request) {
            // Kembalikan stok
            foreach ($transaksiMasuk->detail as $detail) {
                $stok = Stok::where('barang_id', $detail->barang_id)->first();
                if ($stok) {
                    $stok->update(['stok_akhir' => $stok->stok_akhir - $detail->jumlah]);
                }
            }

            $transaksiMasuk->update([
                'status' => 'dibatalkan',
                'keterangan_batal' => $request->keterangan_batal,
            ]);

            AuditLog::catat(1, "Membatalkan transaksi masuk #TM-{$transaksiMasuk->id} - Alasan: {$request->keterangan_batal}");
        });

        return redirect()->route('barang-masuk.index')->with('success', 'Transaksi berhasil dibatalkan!');
    }
}
