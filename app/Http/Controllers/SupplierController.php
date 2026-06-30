<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::query();

        if ($request->filled('search')) {
            $query->where('nama_supplier', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('jenis')) {
            $query->where('jenis_supplier', $request->jenis);
        }
        if ($request->filled('status')) {
            $query->where('aktif', $request->status === 'aktif' ? 1 : 0);
        }

        $suppliers = $query->latest('supplier_id')->paginate(10);

        return view('supplier.index', compact('suppliers'));
    }

    public function create()
    {
        return view('supplier.form', ['supplier' => null]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_supplier' => 'required|string|max:50',
            'jenis_supplier' => 'nullable|string|max:50',
            'kontak' => 'nullable|string|max:30',
            'alamat' => 'nullable|string|max:100',
            'aktif' => 'required|boolean',
        ]);

        Supplier::create($validated);

        return redirect()->route('supplier.index')
            ->with('success', '✅ Supplier berhasil ditambahkan!');
    }

    public function edit(Supplier $supplier)
    {
        return view('supplier.form', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'nama_supplier' => 'required|string|max:50',
            'jenis_supplier' => 'nullable|string|max:50',
            'kontak' => 'nullable|string|max:30',
            'alamat' => 'nullable|string|max:100',
            'aktif' => 'required|boolean',
        ]);

        $supplier->update($validated);

        return redirect()->route('supplier.index')
            ->with('success', '✅ Supplier berhasil diperbarui!');
    }

    public function destroy(Supplier $supplier)
    {
        $usedInRencana = \DB::table('rencana_detail')
            ->where('supplier_id', $supplier->supplier_id)->exists();
        $usedInPenerimaan = \DB::table('penerimaan_detail')
            ->where('supplier_id', $supplier->supplier_id)->exists();

        if ($usedInRencana || $usedInPenerimaan) {
            $supplier->update(['aktif' => 0]);
            return redirect()->route('supplier.index')
                ->with('warning', '⚠️ Supplier sudah digunakan dalam transaksi. Status dinonaktifkan.');
        }

        $supplier->delete();
        return redirect()->route('supplier.index')
            ->with('success', '🗑️ Supplier berhasil dihapus!');
    }
}
