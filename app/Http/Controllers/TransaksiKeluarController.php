<?php

namespace App\Http\Controllers;

use App\Models\TransaksiKeluar;
use App\Models\DetailTransaksiKeluar;
use App\Models\Barang;
use App\Models\Stok;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiKeluarController extends Controller
{
    public function index(Request $request)
    {
        $query = TransaksiKeluar::with('user')
            ->withCount('detail');

        if ($request->filled('search')) {
            $query->where('tujuan', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transaksi = $query->orderBy('tanggal_keluar', 'desc')->paginate(15)->withQueryString();

        return view('barang-keluar.index', compact('transaksi'));
    }

    public function create()
    {
        $barangs = Barang::with('stok')->get();
        return view('barang-keluar.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_keluar' => 'required|date',
            'tujuan' => 'required|string|max:150',
            'items' => 'required|array|min:1',
            'items.*.barang_id' => 'required|exists:barang,id',
            'items.*.jumlah' => 'required|integer|min:1',
            'items.*.harga' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($validated) {
            $transaksi = TransaksiKeluar::create([
                'tanggal_keluar' => $validated['tanggal_keluar'],
                'tujuan' => $validated['tujuan'],
                'user_id' => 1,
                'status' => 'aktif',
            ]);

            foreach ($validated['items'] as $item) {
                DetailTransaksiKeluar::create([
                    'transaksi_keluar_id' => $transaksi->id,
                    'barang_id' => $item['barang_id'],
                    'jumlah' => $item['jumlah'],
                    'harga' => $item['harga'],
                ]);

                $stok = Stok::where('barang_id', $item['barang_id'])->first();
                if ($stok) {
                    $stok->update(['stok_akhir' => $stok->stok_akhir - $item['jumlah']]);
                }
            }

            AuditLog::catat(1, "Menambah transaksi keluar #TK-{$transaksi->id} ke {$validated['tujuan']}");
        });

        return redirect()->route('barang-keluar.index')->with('success', 'Transaksi keluar berhasil ditambahkan!');
    }

    public function show(TransaksiKeluar $transaksiKeluar)
    {
        $transaksiKeluar->load('user', 'detail.barang');
        return view('barang-keluar.show', compact('transaksiKeluar'));
    }

    public function cancel(TransaksiKeluar $transaksiKeluar, Request $request)
    {
        $request->validate([
            'keterangan_batal' => 'required|string',
        ]);

        DB::transaction(function () use ($transaksiKeluar, $request) {
            foreach ($transaksiKeluar->detail as $detail) {
                $stok = Stok::where('barang_id', $detail->barang_id)->first();
                if ($stok) {
                    $stok->update(['stok_akhir' => $stok->stok_akhir + $detail->jumlah]);
                }
            }

            $transaksiKeluar->update([
                'status' => 'dibatalkan',
                'keterangan_batal' => $request->keterangan_batal,
            ]);

            AuditLog::catat(1, "Membatalkan transaksi keluar #TK-{$transaksiKeluar->id} - Alasan: {$request->keterangan_batal}");
        });

        return redirect()->route('barang-keluar.index')->with('success', 'Transaksi berhasil dibatalkan!');
    }
}
