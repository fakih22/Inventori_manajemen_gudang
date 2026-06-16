<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Stok;
use App\Models\TransaksiMasuk;
use App\Models\TransaksiKeluar;
use App\Models\DetailTransaksiMasuk;
use App\Models\DetailTransaksiKeluar;
use App\Models\Kategori;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalJenis = Barang::count();
        $totalStok = Stok::sum('stok_akhir');
        $hampirHabis = Barang::whereHas('stok', function ($q) {
            $q->whereColumn('stok_akhir', '<=', 'barang.stok_minimum');
        })->count();

        // Fallback: count barang where any stok record is below minimum
        if ($hampirHabis === 0) {
            $hampirHabis = \DB::table('barang')
                ->join('stok', 'barang.id', '=', 'stok.barang_id')
                ->whereRaw('stok.stok_akhir <= barang.stok_minimum')
                ->distinct('barang.id')
                ->count('barang.id');
        }

        $totalTransaksi = TransaksiMasuk::aktif()
            ->whereMonth('tanggal_masuk', Carbon::now()->month)
            ->whereYear('tanggal_masuk', Carbon::now()->year)
            ->count()
            + TransaksiKeluar::aktif()
            ->whereMonth('tanggal_keluar', Carbon::now()->month)
            ->whereYear('tanggal_keluar', Carbon::now()->year)
            ->count();

        $barangHampirHabis = \DB::table('barang')
            ->join('stok', 'barang.id', '=', 'stok.barang_id')
            ->join('gudang', 'stok.gudang_id', '=', 'gudang.id')
            ->join('kategori', 'barang.kategori_id', '=', 'kategori.id')
            ->whereRaw('stok.stok_akhir <= barang.stok_minimum')
            ->select('barang.*', 'stok.stok_akhir', 'gudang.nama_gudang', 'kategori.nama_kategori')
            ->orderBy('stok.stok_akhir')
            ->get();

        $aktivitasTerkini = AuditLog::with('user')
            ->orderBy('waktu', 'desc')
            ->limit(5)
            ->get();

        // Chart data - barang masuk per bulan (8 bulan terakhir)
        $chartLabels = [];
        $chartMasuk = [];
        $chartKeluar = [];
        for ($i = 7; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $chartLabels[] = $date->translatedFormat('M');
            $chartMasuk[] = DetailTransaksiMasuk::whereHas('transaksiMasuk', function ($q) use ($date) {
                $q->aktif()->whereMonth('tanggal_masuk', $date->month)->whereYear('tanggal_masuk', $date->year);
            })->sum('jumlah');
            $chartKeluar[] = DetailTransaksiKeluar::whereHas('transaksiKeluar', function ($q) use ($date) {
                $q->aktif()->whereMonth('tanggal_keluar', $date->month)->whereYear('tanggal_keluar', $date->year);
            })->sum('jumlah');
        }

        // Donut chart - komposisi stok per kategori
        $kategoris = Kategori::withSum('barang as total_stok_computed', 'stok_minimum')->get();
        $donutLabels = [];
        $donutData = [];
        foreach (Kategori::all() as $kat) {
            $donutLabels[] = $kat->nama_kategori;
            $total = \DB::table('stok')
                ->join('barang', 'stok.barang_id', '=', 'barang.id')
                ->where('barang.kategori_id', $kat->id)
                ->sum('stok.stok_akhir');
            $donutData[] = $total;
        }

        return view('dashboard.index', compact(
            'totalJenis', 'totalStok', 'hampirHabis', 'totalTransaksi',
            'barangHampirHabis', 'aktivitasTerkini',
            'chartLabels', 'chartMasuk', 'chartKeluar',
            'donutLabels', 'donutData'
        ));
    }
}
