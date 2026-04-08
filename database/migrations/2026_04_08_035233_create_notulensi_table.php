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
        Schema::create('notulensi', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('isi'); // Menggunakan text karena isi rapat biasanya panjang
            $table->date('tanggal');
            $table->string('tempat');
            $table->string('file_lampiran')->nullable();
            
            /**
             * Relasi ke tabel anggota.
             * onDelete('cascade') memastikan jika anggota yang membuat notulensi dihapus,
             * data notulensi ini ikut terhapus otomatis (Anti Error 500).
             */
            $table->foreignId('dibuat_oleh')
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
        Schema::dropIfExists('notulensi');
    }
};