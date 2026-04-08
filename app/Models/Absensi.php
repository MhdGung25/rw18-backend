<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    protected $table = 'absensi';

    // Karena di migration ada $table->timestamps(), maka ini harus true (default)
    public $timestamps = true; 

    protected $fillable = ['tanggal', 'keterangan', 'file_pdf', 'foto', 'uploaded_by'];

    /**
     * Relasi balik ke Anggota
     */
    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'uploaded_by');
    }
}