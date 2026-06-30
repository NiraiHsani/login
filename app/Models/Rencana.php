<?php
// app/Models/Rencana.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rencana extends Model
{
    // Nama tabel di database
    protected $table = 'rencana';

    // Primary key custom (bukan 'id')
    protected $primaryKey = 'rencana_id';

    // ✅ Handle tabel yang punya 'created_at' tapi TIDAK punya 'updated_at'
    // Laravel butuh config ini agar tidak error saat save
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;
    // hapus baris: public $timestamps = false;

    // Kolom yang boleh diisi mass-assignment (security feature Laravel)
    protected $fillable = [
        'tanggal_mulai',
        'tanggal_selesai',
        'jumlah_porsi',
        'no_nota',        // ← TAMBAHKAN: untuk referensi nota unik
        'user_id',
        'status',
        'approved_by',
        'approved_at',
        'catatan_approval'
    ];

    public function penerimaan()
    {
        return $this->hasMany(\App\Models\Penerimaan::class, 'rencana_id', 'rencana_id');
    }
    // Relasi: 1 Rencana punya banyak Detail
    public function details()
    {
        return $this->hasMany(RencanaDetail::class, 'rencana_id', 'rencana_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by', 'user_id');
    }
}