<?php

namespace App\Http\Controllers;

use App\Models\Satuan;
use Illuminate\Http\Request;

class SatuanController extends Controller
{
    public function index()
    {
        $satuans = Satuan::orderBy('satuan_id')->paginate(10);
        return view('satuan.index', compact('satuans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_satuan' => 'required|string|max:50|unique:satuan,nama_satuan',
            'is_active' => 'required|boolean',
        ]);

        $satuan = Satuan::create($validated);

        return response()->json([
            'success' => true,
            'message' => '✅ Satuan berhasil ditambahkan!',
            'data' => $satuan
        ]);
    }

    public function update(Request $request, Satuan $satuan)
    {
        $validated = $request->validate([
            'nama_satuan' => 'required|string|max:50|unique:satuan,nama_satuan,' . $satuan->satuan_id . ',satuan_id',
            'is_active' => 'required|boolean',
        ]);

        $satuan->update($validated);

        return response()->json([
            'success' => true,
            'message' => '✅ Satuan berhasil diperbarui!',
            'data' => $satuan->fresh()
        ]);
    }

    public function destroy(Satuan $satuan)
    {
        $usedInMaster = \DB::table('master_bahan')->where('satuan_id', $satuan->satuan_id)->exists();
        $usedInRencana = \DB::table('rencana_detail')->where('satuan_id', $satuan->satuan_id)->exists();

        if ($usedInMaster || $usedInRencana) {
            $satuan->update(['is_active' => 0]);
            return response()->json([
                'success' => false,
                'message' => '⚠️ Satuan sudah dipakai di data lain. Satuan dinonaktifkan saja.',
                'deactivated' => true
            ]);
        }

        $satuan->delete();

        return response()->json([
            'success' => true,
            'message' => '🗑️ Satuan berhasil dihapus!'
        ]);
    }
}
