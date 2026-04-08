<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dokumentasi extends Model
{
    use HasFactory;

    // Nama tabel di database (karena migration pakai 'dokumentasi')
    protected $table = 'dokumentasi';

    // Kolom yang bisa diisi secara massal (Mass Assignment)
    protected $fillable = [
        'kegiatan_id',
        'file_foto',
        'keterangan',
    ];

    /**
     * Relasi Kebalikan: Satu dokumentasi dimiliki oleh satu kegiatan
     * Ini digunakan agar kita bisa tahu foto ini milik kegiatan apa
     */
    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id', 'id');
    }
}