<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::withCount('transaksiMasuk');

        if ($request->filled('search')) {
            $query->where('nama_supplier', 'like', '%' . $request->search . '%');
        }

        $suppliers = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('supplier.index', compact('suppliers'));
    }

    public function create()
    {
        return view('supplier.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_supplier' => 'required|string|max:150',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string|max:20',
            'email' => 'nullable|email',
        ]);

        $supplier = Supplier::create($validated);

        AuditLog::catat(1, "Menambah supplier baru: {$supplier->nama_supplier}");

        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil ditambahkan!');
    }

    public function show(Supplier $supplier)
    {
        $supplier->load('transaksiMasuk.detail.barang');
        return view('supplier.show', compact('supplier'));
    }

    public function edit(Supplier $supplier)
    {
        return view('supplier.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'nama_supplier' => 'required|string|max:150',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string|max:20',
            'email' => 'nullable|email',
        ]);

        $supplier->update($validated);

        AuditLog::catat(1, "Mengupdate supplier: {$supplier->nama_supplier}");

        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil diupdate!');
    }

    public function destroy(Supplier $supplier)
    {
        $nama = $supplier->nama_supplier;
        $supplier->delete();

        AuditLog::catat(1, "Menghapus supplier: {$nama}");

        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil dihapus!');
    }
}
