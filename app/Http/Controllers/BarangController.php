<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Stok;
use App\Models\Gudang;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with('kategori');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_barang', 'like', '%' . $request->search . '%')
                  ->orWhere('kode_barang', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        $barang = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();
        $kategoris = Kategori::all();

        return view('barang.index', compact('barang', 'kategoris'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        $gudangs = Gudang::all();
        return view('barang.create', compact('kategoris', 'gudangs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_barang' => 'required|string|unique:barang,kode_barang',
            'nama_barang' => 'required|string|max:150',
            'kategori_id' => 'required|exists:kategori,id',
            'satuan' => 'required|string|max:50',
            'harga_beli' => 'required|numeric|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'gudang_id' => 'required|exists:gudang,id',
            'stok_awal' => 'required|integer|min:0',
        ]);

        $barang = Barang::create($validated);

        Stok::create([
            'barang_id' => $barang->id,
            'gudang_id' => $validated['gudang_id'],
            'stok_awal' => $validated['stok_awal'],
            'stok_akhir' => $validated['stok_awal'],
        ]);

        AuditLog::catat(1, "Menambah barang baru: {$barang->nama_barang} ({$barang->kode_barang})");

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    public function show(Barang $barang)
    {
        $barang->load('kategori', 'stok.gudang', 'detailTransaksiMasuk.transaksiMasuk', 'detailTransaksiKeluar.transaksiKeluar');
        return view('barang.show', compact('barang'));
    }

    public function edit(Barang $barang)
    {
        $kategoris = Kategori::all();
        return view('barang.edit', compact('barang', 'kategoris'));
    }

    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'kode_barang' => 'required|string|unique:barang,kode_barang,' . $barang->id,
            'nama_barang' => 'required|string|max:150',
            'kategori_id' => 'required|exists:kategori,id',
            'satuan' => 'required|string|max:50',
            'harga_beli' => 'required|numeric|min:0',
            'stok_minimum' => 'required|integer|min:0',
        ]);

        $barang->update($validated);

        AuditLog::catat(1, "Mengupdate barang: {$barang->nama_barang} ({$barang->kode_barang})");

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diupdate!');
    }

    public function destroy(Barang $barang)
    {
        $nama = $barang->nama_barang;
        $kode = $barang->kode_barang;
        $barang->delete();

        AuditLog::catat(1, "Menghapus barang: {$nama} ({$kode})");

        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus!');
    }
}
