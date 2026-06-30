<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenggunaanDetail extends Model
{
    protected $table = 'penggunaan_detail';
    protected $primaryKey = 'penggunaan_detail_id';
    public $timestamps = false;

    protected $fillable = [
        'penggunaan_id',
        'master_bahan_id',
        'jumlah_digunakan',
        'jumlah_retur',
        'parent_detail_id',   
        'is_inherited',  
        'keterangan',
    ];

    // Relasi
    public function penggunaan()
    {
        return $this->belongsTo(Penggunaan::class, 'penggunaan_id', 'penggunaan_id');
    }

    public function bahan()
    {
        return $this->belongsTo(MasterBahan::class, 'master_bahan_id', 'master_bahan_id');
    }

    public function satuan()
    {
        return $this->hasOneThrough(Satuan::class, MasterBahan::class, 'master_bahan_id', 'satuan_id', 'master_bahan_id', 'satuan_id');
    }

    public function parentDetail()
    {
        return $this->belongsTo(PenggunaanDetail::class, 'parent_detail_id', 'penggunaan_detail_id');
    }
}