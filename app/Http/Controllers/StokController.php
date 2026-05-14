<?php
namespace App\Http\Controllers;

use App\Models\MasterBahan;

class StokController extends Controller
{
    public function index()
    {
        $bahan = MasterBahan::where('is_active', 1)
            ->with('satuan')
            ->get()
            ->map(fn($b) => [
                'id' => $b->master_bahan_id,
                'nama' => $b->nama_bahan,
                'satuan' => $b->satuan->nama_satuan ?? 'pcs',
                'stok' => $b->stok_tersedia, // panggil accessor
            ]);
        
        return view('stok.index', compact('bahan'));
    }
    
    public function detail($id)
    {
        $bahan = MasterBahan::with('satuan')->findOrFail($id);
        $riwayat = $this->getRiwayat($id);
        
        return view('stok.detail', compact('bahan', 'riwayat'));
    }
    
    private function getRiwayat($bahanId)
    {
        // Gabung penerimaan & penggunaan
        $penerimaan = \App\Models\PenerimaanDetail::where('master_bahan_id', $bahanId)
            ->with('penerimaan')
            ->get()
            ->map(fn($p) => [
                'tanggal' => $p->penerimaan->tanggal_penerimaan,
                'jenis' => '📥 Penerimaan',
                'masuk' => $p->jumlah_baik,
                'keluar' => 0,
                'keterangan' => "Nota: {$p->penerimaan->nomor_nota}",
            ]);
        
        $penggunaan = \App\Models\PenggunaanDetail::where('master_bahan_id', $bahanId)
            ->with('penggunaan')
            ->get()
            ->map(fn($p) => [
                'tanggal' => $p->penggunaan->tanggal_penggunaan,
                'jenis' => '📤 ' . ucfirst($p->penggunaan->jenis_penggunaan),
                'masuk' => 0,
                'keluar' => $p->jumlah_digunakan,
                'keterangan' => $p->keterangan,
            ]);
        
        // Gabung & urutkan
        return $penerimaan->concat($penggunaan)
            ->sortByDesc('tanggal')
            ->values();
    }
}