<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Data dummy lengkap untuk Warehouse Management System
     */
    public function run(): void
    {
        // ================================================================
        // 1. USERS
        // ================================================================
        $adminId = DB::table('users')->insertGetId([
            'nama' => 'Admin WMS',
            'email' => 'admin@wms-pro.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $managerId = DB::table('users')->insertGetId([
            'nama' => 'Budi Santoso',
            'email' => 'manager@wms-pro.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $staffId = DB::table('users')->insertGetId([
            'nama' => 'Siti Rahayu',
            'email' => 'staff@wms-pro.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $staff2Id = DB::table('users')->insertGetId([
            'nama' => 'Ahmad Fauzi',
            'email' => 'staff2@wms-pro.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // ================================================================
        // 2. KATEGORI
        // ================================================================
        $kategoriData = [
            ['nama_kategori' => 'Material Bangunan', 'keterangan' => 'Semen, besi, batu bata, pasir, keramik, dan material konstruksi lainnya'],
            ['nama_kategori' => 'Alat Listrik', 'keterangan' => 'Kabel, MCB, saklar, stop kontak, lampu, dan peralatan instalasi listrik'],
            ['nama_kategori' => 'Cat & Finishing', 'keterangan' => 'Cat tembok, cat kayu, pernis, thinner, plamir, dan produk finishing'],
            ['nama_kategori' => 'Pipa & Sanitasi', 'keterangan' => 'Pipa PVC, fitting, kran, closet, wastafel, dan perlengkapan sanitasi'],
            ['nama_kategori' => 'Peralatan', 'keterangan' => 'Alat tukang, bor, gergaji, obeng, dan peralatan kerja lainnya'],
        ];

        $kategoriIds = [];
        foreach ($kategoriData as $k) {
            $kategoriIds[] = DB::table('kategori')->insertGetId(array_merge($k, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // ================================================================
        // 3. SUPPLIER
        // ================================================================
        $supplierData = [
            ['nama_supplier' => 'PT. Semen Indonesia Tbk', 'alamat' => 'Jl. Veteran No. 120, Gresik, Jawa Timur', 'no_telepon' => '031-3981732', 'email' => 'order@semenindonesia.com'],
            ['nama_supplier' => 'CV. Baja Makmur Sentosa', 'alamat' => 'Jl. Industri Raya No. 45, Tangerang, Banten', 'no_telepon' => '021-5523876', 'email' => 'sales@bajamakmur.co.id'],
            ['nama_supplier' => 'PT. Mowilex Indonesia', 'alamat' => 'Jl. Raya Serang KM. 12, Tangerang, Banten', 'no_telepon' => '021-5960761', 'email' => 'info@mowilex.com'],
            ['nama_supplier' => 'PT. Wavin Duta Jaya', 'alamat' => 'Jl. Mercedes Benz No. 550, Wanaherang, Bogor', 'no_telepon' => '021-8670788', 'email' => 'order@wavin.co.id'],
            ['nama_supplier' => 'CV. Elektrik Jaya', 'alamat' => 'Jl. Mangga Dua Raya No. 88, Jakarta Utara', 'no_telepon' => '021-6125543', 'email' => 'sales@elektrikjaya.com'],
            ['nama_supplier' => 'PT. Holcim Indonesia', 'alamat' => 'Jl. Jendral Sudirman Kav. 61-62, Jakarta Selatan', 'no_telepon' => '021-5245670', 'email' => 'cs@holcim.co.id'],
        ];

        $supplierIds = [];
        foreach ($supplierData as $s) {
            $supplierIds[] = DB::table('supplier')->insertGetId(array_merge($s, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // ================================================================
        // 4. GUDANG
        // ================================================================
        $gudangData = [
            ['nama_gudang' => 'Gudang Utama', 'lokasi' => 'Jl. Raya Industri No. 1, Kawasan Industri Pulogadung, Jakarta Timur'],
            ['nama_gudang' => 'Gudang Cabang 1', 'lokasi' => 'Jl. Raya Bogor KM. 30, Cimanggis, Depok'],
            ['nama_gudang' => 'Gudang Cabang 2', 'lokasi' => 'Jl. Raya Serpong KM. 7, Tangerang Selatan, Banten'],
        ];

        $gudangIds = [];
        foreach ($gudangData as $g) {
            $gudangIds[] = DB::table('gudang')->insertGetId(array_merge($g, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // ================================================================
        // 5. BARANG (25 items)
        // ================================================================
        $barangData = [
            // Material Bangunan (kategori 0)
            ['kode_barang' => 'BRG-001', 'nama_barang' => 'Semen Portland 50kg',       'kategori_id' => $kategoriIds[0], 'satuan' => 'sak',    'harga_beli' => 75000.00,   'stok_minimum' => 50],
            ['kode_barang' => 'BRG-002', 'nama_barang' => 'Besi Beton 10mm',            'kategori_id' => $kategoriIds[0], 'satuan' => 'batang',  'harga_beli' => 85000.00,   'stok_minimum' => 30],
            ['kode_barang' => 'BRG-003', 'nama_barang' => 'Batu Bata Merah',            'kategori_id' => $kategoriIds[0], 'satuan' => 'buah',    'harga_beli' => 1200.00,    'stok_minimum' => 1000],
            ['kode_barang' => 'BRG-004', 'nama_barang' => 'Pasir Cor',                  'kategori_id' => $kategoriIds[0], 'satuan' => 'm³',      'harga_beli' => 350000.00,  'stok_minimum' => 10],
            ['kode_barang' => 'BRG-005', 'nama_barang' => 'Keramik 40x40 Putih',        'kategori_id' => $kategoriIds[0], 'satuan' => 'dus',     'harga_beli' => 65000.00,   'stok_minimum' => 100],
            ['kode_barang' => 'BRG-006', 'nama_barang' => 'Triplek 12mm',               'kategori_id' => $kategoriIds[0], 'satuan' => 'lembar',  'harga_beli' => 185000.00,  'stok_minimum' => 30],
            ['kode_barang' => 'BRG-007', 'nama_barang' => 'Semen Tiga Roda 40kg',       'kategori_id' => $kategoriIds[0], 'satuan' => 'sak',     'harga_beli' => 62000.00,   'stok_minimum' => 80],

            // Alat Listrik (kategori 1)
            ['kode_barang' => 'BRG-008', 'nama_barang' => 'Kabel NYM 2x2.5mm 50m',     'kategori_id' => $kategoriIds[1], 'satuan' => 'roll',    'harga_beli' => 450000.00,  'stok_minimum' => 20],
            ['kode_barang' => 'BRG-009', 'nama_barang' => 'MCB 16A Schneider',          'kategori_id' => $kategoriIds[1], 'satuan' => 'pcs',     'harga_beli' => 85000.00,   'stok_minimum' => 15],
            ['kode_barang' => 'BRG-010', 'nama_barang' => 'Saklar Tunggal Panasonic',   'kategori_id' => $kategoriIds[1], 'satuan' => 'pcs',     'harga_beli' => 35000.00,   'stok_minimum' => 25],
            ['kode_barang' => 'BRG-011', 'nama_barang' => 'Stop Kontak 3 Lubang',       'kategori_id' => $kategoriIds[1], 'satuan' => 'pcs',     'harga_beli' => 42000.00,   'stok_minimum' => 20],
            ['kode_barang' => 'BRG-012', 'nama_barang' => 'Lampu LED 12W Philips',      'kategori_id' => $kategoriIds[1], 'satuan' => 'pcs',     'harga_beli' => 28000.00,   'stok_minimum' => 50],

            // Cat & Finishing (kategori 2)
            ['kode_barang' => 'BRG-013', 'nama_barang' => 'Cat Tembok Putih 5kg',       'kategori_id' => $kategoriIds[2], 'satuan' => 'kaleng',  'harga_beli' => 95000.00,   'stok_minimum' => 25],
            ['kode_barang' => 'BRG-014', 'nama_barang' => 'Cat Tembok Cream 5kg',       'kategori_id' => $kategoriIds[2], 'satuan' => 'kaleng',  'harga_beli' => 98000.00,   'stok_minimum' => 20],
            ['kode_barang' => 'BRG-015', 'nama_barang' => 'Plamir Tembok 5kg',          'kategori_id' => $kategoriIds[2], 'satuan' => 'kaleng',  'harga_beli' => 55000.00,   'stok_minimum' => 15],
            ['kode_barang' => 'BRG-016', 'nama_barang' => 'Thinner A 1L',               'kategori_id' => $kategoriIds[2], 'satuan' => 'botol',   'harga_beli' => 32000.00,   'stok_minimum' => 30],
            ['kode_barang' => 'BRG-017', 'nama_barang' => 'Pernis Kayu 1L',             'kategori_id' => $kategoriIds[2], 'satuan' => 'kaleng',  'harga_beli' => 45000.00,   'stok_minimum' => 15],

            // Pipa & Sanitasi (kategori 3)
            ['kode_barang' => 'BRG-018', 'nama_barang' => 'Pipa PVC 4 inch 4m',         'kategori_id' => $kategoriIds[3], 'satuan' => 'batang',  'harga_beli' => 78000.00,   'stok_minimum' => 40],
            ['kode_barang' => 'BRG-019', 'nama_barang' => 'Pipa PVC 2 inch 4m',         'kategori_id' => $kategoriIds[3], 'satuan' => 'batang',  'harga_beli' => 42000.00,   'stok_minimum' => 50],
            ['kode_barang' => 'BRG-020', 'nama_barang' => 'Kran Air Wasser',            'kategori_id' => $kategoriIds[3], 'satuan' => 'pcs',     'harga_beli' => 65000.00,   'stok_minimum' => 20],
            ['kode_barang' => 'BRG-021', 'nama_barang' => 'Elbow PVC 4 inch',           'kategori_id' => $kategoriIds[3], 'satuan' => 'pcs',     'harga_beli' => 15000.00,   'stok_minimum' => 30],

            // Peralatan (kategori 4)
            ['kode_barang' => 'BRG-022', 'nama_barang' => 'Bor Listrik Bosch 13mm',     'kategori_id' => $kategoriIds[4], 'satuan' => 'unit',    'harga_beli' => 750000.00,  'stok_minimum' => 5],
            ['kode_barang' => 'BRG-023', 'nama_barang' => 'Gergaji Besi 12 inch',       'kategori_id' => $kategoriIds[4], 'satuan' => 'pcs',     'harga_beli' => 45000.00,   'stok_minimum' => 10],
            ['kode_barang' => 'BRG-024', 'nama_barang' => 'Obeng Set 8 in 1',           'kategori_id' => $kategoriIds[4], 'satuan' => 'set',     'harga_beli' => 65000.00,   'stok_minimum' => 10],
            ['kode_barang' => 'BRG-025', 'nama_barang' => 'Meteran 5m Stanley',         'kategori_id' => $kategoriIds[4], 'satuan' => 'pcs',     'harga_beli' => 55000.00,   'stok_minimum' => 15],
        ];

        $barangIds = [];
        foreach ($barangData as $b) {
            $barangIds[] = DB::table('barang')->insertGetId(array_merge($b, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // ================================================================
        // 6. STOK (per barang per gudang)
        // ================================================================
        $stokData = [
            // Gudang Utama - beberapa barang hampir habis
            ['barang_id' => $barangIds[0],  'gudang_id' => $gudangIds[0], 'stok_awal' => 200, 'stok_akhir' => 5],     // Semen - KRITIS
            ['barang_id' => $barangIds[1],  'gudang_id' => $gudangIds[0], 'stok_awal' => 100, 'stok_akhir' => 12],    // Besi - WARNING
            ['barang_id' => $barangIds[2],  'gudang_id' => $gudangIds[0], 'stok_awal' => 5000, 'stok_akhir' => 3200],
            ['barang_id' => $barangIds[3],  'gudang_id' => $gudangIds[0], 'stok_awal' => 50, 'stok_akhir' => 28],
            ['barang_id' => $barangIds[4],  'gudang_id' => $gudangIds[0], 'stok_awal' => 300, 'stok_akhir' => 20],    // Keramik - WARNING
            ['barang_id' => $barangIds[5],  'gudang_id' => $gudangIds[0], 'stok_awal' => 80, 'stok_akhir' => 45],
            ['barang_id' => $barangIds[6],  'gudang_id' => $gudangIds[0], 'stok_awal' => 500, 'stok_akhir' => 380],
            ['barang_id' => $barangIds[7],  'gudang_id' => $gudangIds[0], 'stok_awal' => 50, 'stok_akhir' => 3],      // Kabel - KRITIS
            ['barang_id' => $barangIds[8],  'gudang_id' => $gudangIds[0], 'stok_awal' => 30, 'stok_akhir' => 4],      // MCB - KRITIS
            ['barang_id' => $barangIds[9],  'gudang_id' => $gudangIds[0], 'stok_awal' => 60, 'stok_akhir' => 42],
            ['barang_id' => $barangIds[10], 'gudang_id' => $gudangIds[0], 'stok_awal' => 50, 'stok_akhir' => 35],
            ['barang_id' => $barangIds[11], 'gudang_id' => $gudangIds[0], 'stok_awal' => 200, 'stok_akhir' => 140],
            ['barang_id' => $barangIds[12], 'gudang_id' => $gudangIds[0], 'stok_awal' => 80, 'stok_akhir' => 8],      // Cat Putih - KRITIS
            ['barang_id' => $barangIds[13], 'gudang_id' => $gudangIds[0], 'stok_awal' => 70, 'stok_akhir' => 55],
            ['barang_id' => $barangIds[14], 'gudang_id' => $gudangIds[0], 'stok_awal' => 40, 'stok_akhir' => 30],
            ['barang_id' => $barangIds[15], 'gudang_id' => $gudangIds[0], 'stok_awal' => 100, 'stok_akhir' => 72],
            ['barang_id' => $barangIds[16], 'gudang_id' => $gudangIds[0], 'stok_awal' => 30, 'stok_akhir' => 22],
            ['barang_id' => $barangIds[17], 'gudang_id' => $gudangIds[0], 'stok_awal' => 100, 'stok_akhir' => 15],    // Pipa 4in - WARNING
            ['barang_id' => $barangIds[18], 'gudang_id' => $gudangIds[0], 'stok_awal' => 120, 'stok_akhir' => 85],
            ['barang_id' => $barangIds[19], 'gudang_id' => $gudangIds[0], 'stok_awal' => 40, 'stok_akhir' => 30],
            ['barang_id' => $barangIds[20], 'gudang_id' => $gudangIds[0], 'stok_awal' => 80, 'stok_akhir' => 55],
            ['barang_id' => $barangIds[21], 'gudang_id' => $gudangIds[0], 'stok_awal' => 10, 'stok_akhir' => 7],
            ['barang_id' => $barangIds[22], 'gudang_id' => $gudangIds[0], 'stok_awal' => 20, 'stok_akhir' => 15],
            ['barang_id' => $barangIds[23], 'gudang_id' => $gudangIds[0], 'stok_awal' => 25, 'stok_akhir' => 18],
            ['barang_id' => $barangIds[24], 'gudang_id' => $gudangIds[0], 'stok_awal' => 30, 'stok_akhir' => 22],

            // Gudang Cabang 1 (sebagian barang)
            ['barang_id' => $barangIds[0],  'gudang_id' => $gudangIds[1], 'stok_awal' => 100, 'stok_akhir' => 75],
            ['barang_id' => $barangIds[5],  'gudang_id' => $gudangIds[1], 'stok_awal' => 50, 'stok_akhir' => 8],      // Triplek - KRITIS
            ['barang_id' => $barangIds[12], 'gudang_id' => $gudangIds[1], 'stok_awal' => 40, 'stok_akhir' => 32],
            ['barang_id' => $barangIds[17], 'gudang_id' => $gudangIds[1], 'stok_awal' => 60, 'stok_akhir' => 45],
            ['barang_id' => $barangIds[18], 'gudang_id' => $gudangIds[1], 'stok_awal' => 80, 'stok_akhir' => 60],

            // Gudang Cabang 2 (sebagian barang)
            ['barang_id' => $barangIds[2],  'gudang_id' => $gudangIds[2], 'stok_awal' => 3000, 'stok_akhir' => 2100],
            ['barang_id' => $barangIds[6],  'gudang_id' => $gudangIds[2], 'stok_awal' => 200, 'stok_akhir' => 150],
            ['barang_id' => $barangIds[11], 'gudang_id' => $gudangIds[2], 'stok_awal' => 100, 'stok_akhir' => 72],
            ['barang_id' => $barangIds[17], 'gudang_id' => $gudangIds[2], 'stok_awal' => 80, 'stok_akhir' => 15],     // Pipa - WARNING
        ];

        foreach ($stokData as $s) {
            DB::table('stok')->insert(array_merge($s, [
                'updated_at' => now(),
            ]));
        }

        // ================================================================
        // 7. TRANSAKSI MASUK (dengan beberapa dibatalkan)
        // ================================================================
        $bulanLalu = Carbon::now()->subMonth();

        // Transaksi aktif 1
        $tm1 = DB::table('transaksi_masuk')->insertGetId([
            'tanggal_masuk' => $bulanLalu->copy()->addDays(2)->toDateString(),
            'supplier_id' => $supplierIds[0],
            'user_id' => $adminId,
            'status' => 'aktif',
            'keterangan_batal' => null,
            'created_at' => $bulanLalu->copy()->addDays(2),
            'updated_at' => $bulanLalu->copy()->addDays(2),
        ]);
        DB::table('detail_transaksi_masuk')->insert([
            ['transaksi_masuk_id' => $tm1, 'barang_id' => $barangIds[0], 'jumlah' => 200, 'harga' => 75000.00],
            ['transaksi_masuk_id' => $tm1, 'barang_id' => $barangIds[6], 'jumlah' => 300, 'harga' => 62000.00],
        ]);

        // Transaksi aktif 2
        $tm2 = DB::table('transaksi_masuk')->insertGetId([
            'tanggal_masuk' => $bulanLalu->copy()->addDays(5)->toDateString(),
            'supplier_id' => $supplierIds[1],
            'user_id' => $staffId,
            'status' => 'aktif',
            'keterangan_batal' => null,
            'created_at' => $bulanLalu->copy()->addDays(5),
            'updated_at' => $bulanLalu->copy()->addDays(5),
        ]);
        DB::table('detail_transaksi_masuk')->insert([
            ['transaksi_masuk_id' => $tm2, 'barang_id' => $barangIds[1], 'jumlah' => 100, 'harga' => 85000.00],
            ['transaksi_masuk_id' => $tm2, 'barang_id' => $barangIds[5], 'jumlah' => 80, 'harga' => 185000.00],
        ]);

        // Transaksi aktif 3
        $tm3 = DB::table('transaksi_masuk')->insertGetId([
            'tanggal_masuk' => $bulanLalu->copy()->addDays(10)->toDateString(),
            'supplier_id' => $supplierIds[2],
            'user_id' => $adminId,
            'status' => 'aktif',
            'keterangan_batal' => null,
            'created_at' => $bulanLalu->copy()->addDays(10),
            'updated_at' => $bulanLalu->copy()->addDays(10),
        ]);
        DB::table('detail_transaksi_masuk')->insert([
            ['transaksi_masuk_id' => $tm3, 'barang_id' => $barangIds[12], 'jumlah' => 80, 'harga' => 95000.00],
            ['transaksi_masuk_id' => $tm3, 'barang_id' => $barangIds[13], 'jumlah' => 70, 'harga' => 98000.00],
            ['transaksi_masuk_id' => $tm3, 'barang_id' => $barangIds[15], 'jumlah' => 100, 'harga' => 32000.00],
        ]);

        // Transaksi aktif 4
        $tm4 = DB::table('transaksi_masuk')->insertGetId([
            'tanggal_masuk' => $bulanLalu->copy()->addDays(15)->toDateString(),
            'supplier_id' => $supplierIds[3],
            'user_id' => $staff2Id,
            'status' => 'aktif',
            'keterangan_batal' => null,
            'created_at' => $bulanLalu->copy()->addDays(15),
            'updated_at' => $bulanLalu->copy()->addDays(15),
        ]);
        DB::table('detail_transaksi_masuk')->insert([
            ['transaksi_masuk_id' => $tm4, 'barang_id' => $barangIds[17], 'jumlah' => 100, 'harga' => 78000.00],
            ['transaksi_masuk_id' => $tm4, 'barang_id' => $barangIds[18], 'jumlah' => 120, 'harga' => 42000.00],
            ['transaksi_masuk_id' => $tm4, 'barang_id' => $barangIds[19], 'jumlah' => 40, 'harga' => 65000.00],
        ]);

        // Transaksi aktif 5 (bulan ini)
        $tm5 = DB::table('transaksi_masuk')->insertGetId([
            'tanggal_masuk' => Carbon::now()->subDays(3)->toDateString(),
            'supplier_id' => $supplierIds[4],
            'user_id' => $adminId,
            'status' => 'aktif',
            'keterangan_batal' => null,
            'created_at' => Carbon::now()->subDays(3),
            'updated_at' => Carbon::now()->subDays(3),
        ]);
        DB::table('detail_transaksi_masuk')->insert([
            ['transaksi_masuk_id' => $tm5, 'barang_id' => $barangIds[7], 'jumlah' => 50, 'harga' => 450000.00],
            ['transaksi_masuk_id' => $tm5, 'barang_id' => $barangIds[8], 'jumlah' => 30, 'harga' => 85000.00],
            ['transaksi_masuk_id' => $tm5, 'barang_id' => $barangIds[9], 'jumlah' => 60, 'harga' => 35000.00],
            ['transaksi_masuk_id' => $tm5, 'barang_id' => $barangIds[11], 'jumlah' => 200, 'harga' => 28000.00],
        ]);

        // Transaksi DIBATALKAN
        $tm6 = DB::table('transaksi_masuk')->insertGetId([
            'tanggal_masuk' => $bulanLalu->copy()->addDays(8)->toDateString(),
            'supplier_id' => $supplierIds[5],
            'user_id' => $staffId,
            'status' => 'dibatalkan',
            'keterangan_batal' => 'Barang tidak sesuai spesifikasi. Dikembalikan ke supplier.',
            'created_at' => $bulanLalu->copy()->addDays(8),
            'updated_at' => $bulanLalu->copy()->addDays(9),
        ]);
        DB::table('detail_transaksi_masuk')->insert([
            ['transaksi_masuk_id' => $tm6, 'barang_id' => $barangIds[0], 'jumlah' => 50, 'harga' => 75000.00],
        ]);

        // ================================================================
        // 8. TRANSAKSI KELUAR
        // ================================================================

        // Transaksi keluar aktif 1
        $tk1 = DB::table('transaksi_keluar')->insertGetId([
            'tanggal_keluar' => $bulanLalu->copy()->addDays(3)->toDateString(),
            'tujuan' => 'Proyek Pembangunan Gedung BRI Tower',
            'user_id' => $adminId,
            'status' => 'aktif',
            'keterangan_batal' => null,
            'created_at' => $bulanLalu->copy()->addDays(3),
            'updated_at' => $bulanLalu->copy()->addDays(3),
        ]);
        DB::table('detail_transaksi_keluar')->insert([
            ['transaksi_keluar_id' => $tk1, 'barang_id' => $barangIds[0], 'jumlah' => 100, 'harga' => 75000.00],
            ['transaksi_keluar_id' => $tk1, 'barang_id' => $barangIds[1], 'jumlah' => 50, 'harga' => 85000.00],
            ['transaksi_keluar_id' => $tk1, 'barang_id' => $barangIds[2], 'jumlah' => 1000, 'harga' => 1200.00],
        ]);

        // Transaksi keluar aktif 2
        $tk2 = DB::table('transaksi_keluar')->insertGetId([
            'tanggal_keluar' => $bulanLalu->copy()->addDays(7)->toDateString(),
            'tujuan' => 'Renovasi Rumah Sakit Harapan Kita',
            'user_id' => $staffId,
            'status' => 'aktif',
            'keterangan_batal' => null,
            'created_at' => $bulanLalu->copy()->addDays(7),
            'updated_at' => $bulanLalu->copy()->addDays(7),
        ]);
        DB::table('detail_transaksi_keluar')->insert([
            ['transaksi_keluar_id' => $tk2, 'barang_id' => $barangIds[12], 'jumlah' => 40, 'harga' => 95000.00],
            ['transaksi_keluar_id' => $tk2, 'barang_id' => $barangIds[14], 'jumlah' => 10, 'harga' => 55000.00],
        ]);

        // Transaksi keluar aktif 3
        $tk3 = DB::table('transaksi_keluar')->insertGetId([
            'tanggal_keluar' => $bulanLalu->copy()->addDays(12)->toDateString(),
            'tujuan' => 'Proyek Instalasi Listrik Mall Taman Anggrek',
            'user_id' => $staff2Id,
            'status' => 'aktif',
            'keterangan_batal' => null,
            'created_at' => $bulanLalu->copy()->addDays(12),
            'updated_at' => $bulanLalu->copy()->addDays(12),
        ]);
        DB::table('detail_transaksi_keluar')->insert([
            ['transaksi_keluar_id' => $tk3, 'barang_id' => $barangIds[7], 'jumlah' => 35, 'harga' => 450000.00],
            ['transaksi_keluar_id' => $tk3, 'barang_id' => $barangIds[8], 'jumlah' => 20, 'harga' => 85000.00],
            ['transaksi_keluar_id' => $tk3, 'barang_id' => $barangIds[10], 'jumlah' => 15, 'harga' => 42000.00],
        ]);

        // Transaksi keluar aktif 4 (bulan ini)
        $tk4 = DB::table('transaksi_keluar')->insertGetId([
            'tanggal_keluar' => Carbon::now()->subDays(2)->toDateString(),
            'tujuan' => 'Pembangunan Perumahan Green Valley Cluster D',
            'user_id' => $adminId,
            'status' => 'aktif',
            'keterangan_batal' => null,
            'created_at' => Carbon::now()->subDays(2),
            'updated_at' => Carbon::now()->subDays(2),
        ]);
        DB::table('detail_transaksi_keluar')->insert([
            ['transaksi_keluar_id' => $tk4, 'barang_id' => $barangIds[17], 'jumlah' => 50, 'harga' => 78000.00],
            ['transaksi_keluar_id' => $tk4, 'barang_id' => $barangIds[18], 'jumlah' => 30, 'harga' => 42000.00],
            ['transaksi_keluar_id' => $tk4, 'barang_id' => $barangIds[4], 'jumlah' => 80, 'harga' => 65000.00],
        ]);

        // Transaksi keluar DIBATALKAN
        $tk5 = DB::table('transaksi_keluar')->insertGetId([
            'tanggal_keluar' => $bulanLalu->copy()->addDays(14)->toDateString(),
            'tujuan' => 'Proyek Jembatan Tol (Dibatalkan)',
            'user_id' => $staffId,
            'status' => 'dibatalkan',
            'keterangan_batal' => 'Proyek ditunda karena kendala perizinan. Barang dikembalikan ke gudang.',
            'created_at' => $bulanLalu->copy()->addDays(14),
            'updated_at' => $bulanLalu->copy()->addDays(15),
        ]);
        DB::table('detail_transaksi_keluar')->insert([
            ['transaksi_keluar_id' => $tk5, 'barang_id' => $barangIds[3], 'jumlah' => 20, 'harga' => 350000.00],
            ['transaksi_keluar_id' => $tk5, 'barang_id' => $barangIds[1], 'jumlah' => 30, 'harga' => 85000.00],
        ]);

        // ================================================================
        // 9. LAPORAN
        // ================================================================
        DB::table('laporan')->insert([
            [
                'jenis_laporan' => 'harian',
                'periode_awal' => Carbon::now()->subDay()->toDateString(),
                'periode_akhir' => Carbon::now()->subDay()->toDateString(),
                'total_barang_masuk' => 340,
                'total_barang_keluar' => 160,
                'dibuat_oleh' => $adminId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jenis_laporan' => 'mingguan',
                'periode_awal' => Carbon::now()->subWeek()->startOfWeek()->toDateString(),
                'periode_akhir' => Carbon::now()->subWeek()->endOfWeek()->toDateString(),
                'total_barang_masuk' => 1850,
                'total_barang_keluar' => 1240,
                'dibuat_oleh' => $managerId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jenis_laporan' => 'bulanan',
                'periode_awal' => $bulanLalu->copy()->startOfMonth()->toDateString(),
                'periode_akhir' => $bulanLalu->copy()->endOfMonth()->toDateString(),
                'total_barang_masuk' => 5620,
                'total_barang_keluar' => 3980,
                'dibuat_oleh' => $managerId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jenis_laporan' => 'tahunan',
                'periode_awal' => Carbon::now()->subYear()->startOfYear()->toDateString(),
                'periode_akhir' => Carbon::now()->subYear()->endOfYear()->toDateString(),
                'total_barang_masuk' => 45200,
                'total_barang_keluar' => 38750,
                'dibuat_oleh' => $adminId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // ================================================================
        // 10. AUDIT LOG
        // ================================================================
        DB::table('audit_log')->insert([
            ['user_id' => $adminId, 'aktivitas' => 'Login ke sistem', 'waktu' => Carbon::now()->subHours(6)],
            ['user_id' => $adminId, 'aktivitas' => 'Menambah transaksi masuk #TM-005 (Supplier: CV. Elektrik Jaya)', 'waktu' => Carbon::now()->subDays(3)],
            ['user_id' => $staffId, 'aktivitas' => 'Membatalkan transaksi masuk #TM-006 - Alasan: Barang tidak sesuai spesifikasi', 'waktu' => $bulanLalu->copy()->addDays(9)],
            ['user_id' => $staffId, 'aktivitas' => 'Membatalkan transaksi keluar #TK-005 - Alasan: Proyek ditunda', 'waktu' => $bulanLalu->copy()->addDays(15)],
            ['user_id' => $adminId, 'aktivitas' => 'Menambah transaksi keluar #TK-004 ke Perumahan Green Valley', 'waktu' => Carbon::now()->subDays(2)],
            ['user_id' => $managerId, 'aktivitas' => 'Membuat laporan bulanan periode Januari 2026', 'waktu' => Carbon::now()->subDays(1)],
            ['user_id' => $staff2Id, 'aktivitas' => 'Update stok Kabel NYM 2x2.5mm (+15 roll) koreksi manual', 'waktu' => Carbon::now()->subMinutes(24)],
            ['user_id' => $adminId, 'aktivitas' => 'Export laporan tahunan 2025 ke format PDF', 'waktu' => Carbon::now()->subDays(5)],
            ['user_id' => $staffId, 'aktivitas' => 'Menambah supplier baru: PT. Holcim Indonesia', 'waktu' => $bulanLalu->copy()->addDays(1)],
            ['user_id' => $adminId, 'aktivitas' => 'Menambah barang baru: Meteran 5m Stanley (BRG-025)', 'waktu' => $bulanLalu->copy()->addDays(4)],
        ]);
    }
}
