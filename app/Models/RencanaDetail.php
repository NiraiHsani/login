<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RencanaDetail extends Model
{
    protected $table = 'rencana_detail';
    protected $primaryKey = 'rencana_detail_id';

    public $timestamps = false;

    protected $fillable = [
        'rencana_id',
        'master_bahan_id',
        'supplier_id',
        'jumlah_rencana',
        'harga',
        'satuan_id',
        'subtotal'
    ];

     public function rencana()
    {
        return $this->belongsTo(Rencana::class, 'rencana_id', 'rencana_id');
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
    
    // Relasi ke satuan
    public function satuan()
    {
        return $this->belongsTo(Satuan::class, 'satuan_id', 'satuan_id');
    }
}
