<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\TransaksiMasuk;
use App\Models\TransaksiKeluar;
use App\Models\DetailTransaksiMasuk;
use App\Models\DetailTransaksiKeluar;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Laporan::with('pembuatLaporan');

        if ($request->filled('jenis')) {
            $query->where('jenis_laporan', $request->jenis);
        }

        $laporans = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('laporan.index', compact('laporans'));
    }

    public function create()
    {
        return view('laporan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_laporan' => 'required|in:harian,mingguan,bulanan,tahunan',
            'periode_awal' => 'required|date',
            'periode_akhir' => 'required|date|after_or_equal:periode_awal',
        ]);

        // Hitung total dari transaksi di periode tersebut
        $totalMasuk = DetailTransaksiMasuk::whereHas('transaksiMasuk', function ($q) use ($validated) {
            $q->aktif()
              ->whereBetween('tanggal_masuk', [$validated['periode_awal'], $validated['periode_akhir']]);
        })->sum('jumlah');

        $totalKeluar = DetailTransaksiKeluar::whereHas('transaksiKeluar', function ($q) use ($validated) {
            $q->aktif()
              ->whereBetween('tanggal_keluar', [$validated['periode_awal'], $validated['periode_akhir']]);
        })->sum('jumlah');

        $laporan = Laporan::create([
            'jenis_laporan' => $validated['jenis_laporan'],
            'periode_awal' => $validated['periode_awal'],
            'periode_akhir' => $validated['periode_akhir'],
            'total_barang_masuk' => $totalMasuk,
            'total_barang_keluar' => $totalKeluar,
            'dibuat_oleh' => 1,
        ]);

        AuditLog::catat(1, "Membuat laporan {$validated['jenis_laporan']} periode {$validated['periode_awal']} s/d {$validated['periode_akhir']}");

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil dibuat!');
    }

    public function show(Laporan $laporan)
    {
        $laporan->load('pembuatLaporan');

        // Ambil detail transaksi dalam periode laporan
        $transaksiMasuk = TransaksiMasuk::with('supplier', 'detail.barang')
            ->aktif()
            ->whereBetween('tanggal_masuk', [$laporan->periode_awal, $laporan->periode_akhir])
            ->get();

        $transaksiKeluar = TransaksiKeluar::with('detail.barang')
            ->aktif()
            ->whereBetween('tanggal_keluar', [$laporan->periode_awal, $laporan->periode_akhir])
            ->get();

        return view('laporan.show', compact('laporan', 'transaksiMasuk', 'transaksiKeluar'));
    }

    public function destroy(Laporan $laporan)
    {
        AuditLog::catat(1, "Menghapus laporan {$laporan->jenis_laporan} #{$laporan->id}");
        $laporan->delete();

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil dihapus!');
    }
}
