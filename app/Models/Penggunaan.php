<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penggunaan extends Model
{
    protected $table = 'penggunaan';
    protected $primaryKey = 'penggunaan_id';
    public $timestamps = false; // created_at sudah auto

    protected $fillable = [
        'tanggal_penggunaan',
        'jenis_penggunaan',  // enum: racik, kitchen, pemorsian, operasional
        'jumlah_porsi',      // nullable
        'user_id',  
        'status',        
        'completed_at',     // nullable (user ID atau nama)
    ];

    // Relasi ke detail
    public function details()
    {
        return $this->hasMany(PenggunaanDetail::class, 'penggunaan_id', 'penggunaan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}