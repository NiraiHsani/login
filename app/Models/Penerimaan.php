<?php
// app/Models/Penerimaan.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penerimaan extends Model
{
    protected $table = 'penerimaan';
    protected $primaryKey = 'penerimaan_id';

    // Gunakan const UPDATED_AT untuk handle tabel yang cuma punya created_at
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null; // ← Penting! Karena tabel tidak punya updated_at

    protected $fillable = [
        'rencana_id',
        'tanggal_penerimaan',
        'nomor_nota',
        'status',
        'user_id',
        'foto_nota'
    ];

    //  HAPUS baris ini: public $timestamps = false;

    public function rencana()
    {
        return $this->belongsTo(Rencana::class, 'rencana_id', 'rencana_id');
    }

    public function details()
    {
        return $this->hasMany(PenerimaanDetail::class, 'penerimaan_id', 'penerimaan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    /**
     * Accessor: Decode foto_nota JSON menjadi array
     */
    public function getFotoNotaArrayAttribute()
    {
        if (!$this->foto_nota)
            return [];

        // Sudah array
        if (is_array($this->foto_nota)) {
            return array_filter($this->foto_nota); // Hapus yang kosong
        }

        // String JSON
        $decoded = json_decode($this->foto_nota, true);
        if (is_array($decoded)) {
            return array_filter($decoded);
        }

        // String biasa (data lama)
        return [trim($this->foto_nota)];
    }
}