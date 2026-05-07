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

    public function bahan()
    {
        return $this->belongsTo(MasterBahan::class, 'master_bahan_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function satuan()
    {
        return $this->belongsTo(Satuan::class, 'satuan_id');
    }
}
