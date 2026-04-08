<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Anggota extends Model
{
    use HasFactory;

    // Nama tabel sesuai di database
    protected $table = 'anggota';

    /**
     * Nonaktifkan timestamps jika tabel Anda TIDAK memiliki 
     * kolom created_at dan updated_at.
     */
    public $timestamps = false; 

    protected $fillable = [
        'nama',
        'jabatan',
        'status',
    ];

    /**
     * RELASI: Anggota memiliki banyak Kegiatan
     * Digunakan untuk menghitung total_kegiatan per anggota atau menampilkan agenda.
     */
    public function kegiatan(): HasMany
    {
        // 'penanggung_jawab' adalah foreign key di tabel kegiatan
        return $this->hasMany(Kegiatan::class, 'penanggung_jawab', 'id');
    }

    /**
     * RELASI: Anggota memiliki banyak Absensi
     */
    public function absensi(): HasMany
    {
        return $this->hasMany(Absensi::class, 'uploaded_by', 'id');
    }

    /**
     * RELASI: Anggota memiliki banyak Surat
     */
    public function surat(): HasMany
    {
        return $this->hasMany(Surat::class, 'created_by', 'id');
    }

    /**
     * RELASI: Anggota memiliki banyak Notulensi
     */
    public function notulensi(): HasMany
    {
        return $this->hasMany(Notulensi::class, 'dibuat_oleh', 'id');
    }
}