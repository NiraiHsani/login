<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Satuan extends Model
{
    protected $table = 'satuan';
    protected $primaryKey = 'satuan_id';

    public $timestamps = false;

    protected $fillable = [
        'nama_satuan',
        'is_active',
    ];

    public function scopeAktif($query)
    {
        return $query->where('is_active', 1);
    }
}
