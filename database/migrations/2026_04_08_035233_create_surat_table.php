<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('surat', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat')->unique(); // Nomor surat biasanya unik
            $table->string('judul');
            $table->enum('jenis_surat', ['masuk', 'keluar']);
            $table->string('file_surat');
            $table->date('tanggal');
            $table->string('pengirim');
            $table->string('penerima');
            
            /**
             * Relasi ke tabel anggota.
             * onDelete('cascade') memastikan jika anggota penginput dihapus, 
             * data surat ini tidak menyebabkan error 500 (Foreign Key Constraint).
             */
            $table->foreignId('created_by')
                  ->constrained('anggota') 
                  ->onDelete('cascade'); 
            
            $table->timestamps(); // Menghasilkan created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat');
    }
};