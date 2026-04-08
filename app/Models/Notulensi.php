<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notulensi extends Model
{
    use HasFactory;

    protected $table = 'notulensi';

    // Aktifkan timestamps karena ada di migration
    public $timestamps = true;

    protected $fillable = [
        'judul',
        'isi',
        'tanggal',
        'tempat',
        'file_lampiran',
        'dibuat_oleh'
    ];

    /**
     * Relasi ke Anggota (Pembuat Notulensi)
     */
    public function penulis()
    {
        return $this->belongsTo(Anggota::class, 'dibuat_oleh');
    }
}