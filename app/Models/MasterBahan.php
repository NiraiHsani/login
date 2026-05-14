<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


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

    // Tambahkan method ini di class MasterBahan
    public function getStokTersediaAttribute()
    {
        $penerimaan = $this->penerimaanDetails()->sum('jumlah_baik');

        $penggunaan = $this->penggunaanDetails()
            ->selectRaw('SUM(jumlah_digunakan - COALESCE(jumlah_retur, 0)) as total')
            ->value('total') ?? 0;

        return max(0, $penerimaan - $penggunaan);
    }

}
// ======================
// RELASI
// ======================

//     public function rencanaDetail()
//     {
//         return $this->hasMany(RencanaDetail::class, 'master_bahan_id');
//     }

//     public function penerimaanDetail()
//     {
//         return $this->hasMany(PenerimaanDetail::class, 'master_bahan_id');
//     }

//     public function penggunaanDetail()
//     {
//         return $this->hasMany(PenggunaanDetail::class, 'master_bahan_id');
//     }
// }
