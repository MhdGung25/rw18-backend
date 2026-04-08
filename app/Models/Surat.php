<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'surat';

    // Aktifkan karena di migration ada $table->timestamps()
    public $timestamps = true; 

    protected $fillable = [
        'nomor_surat',
        'judul',
        'jenis_surat',
        'file_surat',
        'tanggal',
        'pengirim',
        'penerima',
        'created_by'
    ];

    /**
     * Relasi ke penginput (Anggota)
     */
    public function pembuat()
    {
        return $this->belongsTo(Anggota::class, 'created_by');
    }
}