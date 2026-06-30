<?php

namespace App\Helpers;

use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class NotifikasiHelper
{
    // Kirim ke 1 user spesifik
    public static function kirimKeUser($userId, $judul, $pesan, $tipe = 'info')
    {
        Notifikasi::create([
            'user_id' => $userId,
            'role_target' => null,
            'judul' => $judul,
            'pesan' => $pesan,
            'tipe' => $tipe,
            'sudah_dibaca' => 0,
            'created_at' => now()
        ]);
    }

    // Kirim ke semua user dengan role tertentu
    public static function kirimKeRole($role, $judul, $pesan, $tipe = 'info')
    {
        $users = User::where('role', $role)->where('aktif', 1)->get();
        
        foreach ($users as $user) {
            self::kirimKeUser($user->user_id, $judul, $pesan, $tipe);
        }
    }

    // Kirim ke SEMUA user
    public static function kirimKeSemua($judul, $pesan, $tipe = 'info')
    {
        Notifikasi::create([
            'user_id' => null,
            'role_target' => 'all',
            'judul' => $judul,
            'pesan' => $pesan,
            'tipe' => $tipe,
            'sudah_dibaca' => 0,
            'created_at' => now()
        ]);
    }

    /**
     * 🔔 CEK STOK MENIPIS UNTUK BAHAN BERULANG
     * 
     * Logika: 
     * - Hanya untuk kategori 'berulang' (makanan & operasional)
     * - Bahan 'sekali_pakai' TIDAK dapat notifikasi
     * - Batas minimum = 10% dari total stok masuk (SUM jumlah_baik)
     * - Jika stok_akhir < 10% total_masuk → kirim notifikasi
     * - Anti-spam: tidak kirim notifikasi yang sama dalam 24 jam
     */
    public static function cekStokMenipis()
    {
        // ✅ QUERY: Ambil bahan berulang yang stoknya di bawah 10%
        $bahanMenipis = DB::table('master_bahan')
            ->join('view_stok_lengkap', 'master_bahan.master_bahan_id', '=', 'view_stok_lengkap.master_bahan_id')
            ->join('satuan', 'master_bahan.satuan_id', '=', 'satuan.satuan_id')
            // Hitung total stok masuk per bahan
            ->leftJoin(DB::raw('(
                SELECT master_bahan_id, SUM(jumlah_baik) as total_masuk 
                FROM penerimaan_detail 
                GROUP BY master_bahan_id
            ) as pm'), 'pm.master_bahan_id', '=', 'master_bahan.master_bahan_id')
            // ✅ HANYA BAHAN BERULANG
            ->where('master_bahan.kategori', 'berulang')
            ->where('master_bahan.is_active', 1)
            // Stok akhir harus > 0 (masih ada) tapi < 10% total masuk
            ->where('view_stok_lengkap.stok_akhir', '>', 0)
            ->where('view_stok_lengkap.stok_akhir', '<', DB::raw('COALESCE(pm.total_masuk, 0) * 0.10'))
            ->select(
                'master_bahan.master_bahan_id',
                'master_bahan.nama_bahan',
                'view_stok_lengkap.stok_akhir',
                'satuan.nama_satuan',
                DB::raw('COALESCE(pm.total_masuk, 0) as total_masuk'),
                DB::raw('COALESCE(pm.total_masuk, 0) * 0.10 as batas_minimum')
            )
            ->get();
        
        foreach ($bahanMenipis as $bahan) {
            // ✅ ANTI-SPAM: Cek apakah sudah ada notifikasi untuk bahan ini dalam 24 jam
            $sudahAda = Notifikasi::where('judul', 'LIKE', '%Stok Menipis: ' . $bahan->nama_bahan . '%')
                ->where('created_at', '>=', now()->subHours(24))
                ->exists();
            
            if (!$sudahAda) {
                self::kirimKeSemua(
                    '⚠️ Stok Menipis: ' . $bahan->nama_bahan,
                    'Stok ' . $bahan->nama_bahan . ' tinggal ' . number_format($bahan->stok_akhir, 2) . ' ' . $bahan->nama_satuan . 
                    ' (batas minimum 10%: ' . number_format($bahan->batas_minimum, 2) . ' ' . $bahan->nama_satuan . '). Segera lakukan pemesanan!',
                    'warning'
                );
            }
        }
        
        // ✅ CEK BAHAN BERULANG YANG STOKNYA HABIS (0 atau negatif)
        $bahanHabis = DB::table('master_bahan')
            ->join('view_stok_lengkap', 'master_bahan.master_bahan_id', '=', 'view_stok_lengkap.master_bahan_id')
            ->join('satuan', 'master_bahan.satuan_id', '=', 'satuan.satuan_id')
            ->where('master_bahan.kategori', 'berulang')
            ->where('master_bahan.is_active', 1)
            ->where('view_stok_lengkap.stok_akhir', '<=', 0)
            ->select(
                'master_bahan.nama_bahan',
                'view_stok_lengkap.stok_akhir',
                'satuan.nama_satuan'
            )
            ->get();
        
        foreach ($bahanHabis as $bahan) {
            $sudahAda = Notifikasi::where('judul', 'LIKE', '%Stok HABIS: ' . $bahan->nama_bahan . '%')
                ->where('created_at', '>=', now()->subHours(24))
                ->exists();
            
            if (!$sudahAda) {
                self::kirimKeSemua(
                    '🚨 Stok HABIS: ' . $bahan->nama_bahan,
                    'Stok ' . $bahan->nama_bahan . ' sudah HABIS (' . number_format($bahan->stok_akhir, 2) . ' ' . $bahan->nama_satuan . '). SEGERA pesan sekarang juga!',
                    'error'
                );
            }
        }
    }
}