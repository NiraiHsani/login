<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenerimaanDetail extends Model
{
    protected $table = 'penerimaan_detail';
    protected $primaryKey = 'penerimaan_detail_id';

    protected $fillable = [
        'penerimaan_id',
        'master_bahan_id',
        'supplier_id',
        'jumlah_rencana',
        'jumlah_datang',
        'jumlah_baik',
        'jumlah_rusak',
        'harga_satuan',
        'foto_baik',
        'foto_rusak',
        'keterangan'
    ];

    public $timestamps = false;

    // RELASI SAYANGKU ke bahan
    public function bahan()
    {
        return $this->belongsTo(MasterBahan::class, 'master_bahan_id');
    }

    // relasi ke supplier
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    // 🔗 ke penerimaan
    public function penerimaan()
    {
        return $this->belongsTo(Penerimaan::class, 'penerimaan_id');
    }

}