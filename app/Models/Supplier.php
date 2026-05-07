<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'supplier'; // FIX DISINI
    protected $primaryKey = 'supplier_id';

    protected $fillable = [
        'nama_supplier',
        'jenis_supplier',
        'kontak',
        'alamat',
        'aktif'
    ];
}