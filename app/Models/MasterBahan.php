<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;


class MasterBahan extends Model
{
    protected $table = 'master_bahan';
    protected $primaryKey = 'master_bahan_id';
    public $timestamps = false; // karna ga pake updated at

    protected $fillable = [
        'nama_bahan',
        'satuan_id',
        'kategori',
        'jenis',
        'lokasi_simpan',
        'stok_min_persen',
        'is_active'
    ];

    // Scope untuk hanya ambil bahan aktif
    public function scopeAktif($query)
    {
        return $query->where('is_active', 1);
    }
    public function penerimaanDetails()
    {
        return $this->hasMany(PenerimaanDetail::class, 'master_bahan_id');
    }

    // Tambahkan di class MasterBahan
    public function penggunaanDetails()
    {
        return $this->hasMany(PenggunaanDetail::class, 'master_bahan_id');
    }
    public function satuan()
    {
        return $this->belongsTo(Satuan::class, 'satuan_id');
    }
    // app/Models/MasterBahan.php


    // app/Models/MasterBahan.php
    /**
     * Hitung stok tersedia untuk tahap tertentu
     * @param string $tahap: 'racik', 'kitchen', 'pemorsian'
     */
    public function getStokUntukTahap($tahap)
    {
        // Racik ambil dari stok bahan baku (gudang)
        if ($tahap === 'racik') {
            return $this->stok_tersedia ?? 0;
        }

        // Kitchen ambil dari total yang sudah diracik - yang sudah dipakai kitchen
        if ($tahap === 'kitchen') {
            $totalDariRacik = \App\Models\PenggunaanDetail::join('penggunaan', 'penggunaan_detail.penggunaan_id', '=', 'penggunaan.penggunaan_id')
                ->where('penggunaan_detail.master_bahan_id', $this->master_bahan_id)
                ->where('penggunaan.jenis_penggunaan', 'racik')
                ->sum('penggunaan_detail.jumlah_digunakan');

            $totalDipakaiKitchen = \App\Models\PenggunaanDetail::join('penggunaan', 'penggunaan_detail.penggunaan_id', '=', 'penggunaan.penggunaan_id')
                ->where('penggunaan_detail.master_bahan_id', $this->master_bahan_id)
                ->where('penggunaan.jenis_penggunaan', 'kitchen')
                ->sum('penggunaan_detail.jumlah_digunakan');

            return max(0, $totalDariRacik - $totalDipakaiKitchen);
        }

        // Pemorsian ambil dari total yang sudah dimasak - yang sudah diporsikan
        if ($tahap === 'pemorsian') {
            $totalDariKitchen = \App\Models\PenggunaanDetail::join('penggunaan', 'penggunaan_detail.penggunaan_id', '=', 'penggunaan.penggunaan_id')
                ->where('penggunaan_detail.master_bahan_id', $this->master_bahan_id)
                ->where('penggunaan.jenis_penggunaan', 'kitchen')
                ->sum('penggunaan_detail.jumlah_digunakan');

            $totalDipakaiPemorsian = \App\Models\PenggunaanDetail::join('penggunaan', 'penggunaan_detail.penggunaan_id', '=', 'penggunaan.penggunaan_id')
                ->where('penggunaan_detail.master_bahan_id', $this->master_bahan_id)
                ->where('penggunaan.jenis_penggunaan', 'pemorsian')
                ->sum('penggunaan_detail.jumlah_digunakan');

            return max(0, $totalDariKitchen - $totalDipakaiPemorsian);
        }

        // Default: pakai stok_tersedia biasa
        return $this->stok_tersedia ?? 0;
    }

    // Tambahkan method ini di class MasterBahan
    public function getStokTersediaAttribute()
    {
        $cacheKey = 'stok_' . $this->master_bahan_id;
        return \Illuminate\Support\Facades\Cache::remember($cacheKey, 300, function () {
            $view = DB::table('view_stok_lengkap')
                ->where('master_bahan_id', $this->master_bahan_id)
                ->first();
            return $view ? (float) $view->stok_akhir : 0;
        });
    }

}
