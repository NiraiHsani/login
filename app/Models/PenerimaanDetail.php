<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenerimaanDetail extends Model
{
    protected $table = 'penerimaan_detail';
    protected $primaryKey = 'penerimaan_detail_id';
    public $timestamps = false;

    protected $fillable = [
        'penerimaan_id',
        'master_bahan_id',
        'jumlah_rencana',
        'jumlah_datang',
        'jumlah_baik',
        'jumlah_rusak',
        'harga_satuan',
        'foto_baik',
        'foto_rusak',
        'foto_timbangan',
        'keterangan',
        'supplier_id',
    ];

    // Relasi ke tabel penerimaan (parent)
    public function penerimaan()
    {
        return $this->belongsTo(Penerimaan::class, 'penerimaan_id', 'penerimaan_id');
    }

    // Relasi ke master_bahan
    public function bahan()
    {
        return $this->belongsTo(MasterBahan::class, 'master_bahan_id', 'master_bahan_id');
    }

    // Relasi ke supplier
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'supplier_id');
    }

    public function satuan()
    {
        return $this->hasOneThrough(Satuan::class, MasterBahan::class, 'master_bahan_id', 'satuan_id', 'master_bahan_id', 'satuan_id');
    }
}