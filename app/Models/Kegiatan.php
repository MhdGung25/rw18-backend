<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kegiatan extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'kegiatan';

    // Kolom yang boleh diisi secara mass-assignment
    protected $fillable = [
        'nama_kegiatan',
        'tanggal',
        'waktu', // Tambahkan ini jika di database Anda ada kolom waktu
        'lokasi',
        'penanggung_jawab',
        'deskripsi'
    ];

    /**
     * Casting data otomatis.
     * Ini penting agar 'tanggal' selalu terbaca sebagai objek Carbon/Date di PHP.
     */
    protected $casts = [
        'tanggal' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relasi ke model Anggota.
     * Menghubungkan kolom 'penanggung_jawab' ke ID di tabel 'anggota'.
     */
    public function penanggungJawab(): BelongsTo
    {
        // Parameter 1: Model tujuan (Anggota)
        // Parameter 2: Foreign Key di tabel ini (penanggung_jawab)
        // Parameter 3: Owner Key di tabel anggota (id)
        return $this->belongsTo(Anggota::class, 'penanggung_jawab', 'id');
    }
}