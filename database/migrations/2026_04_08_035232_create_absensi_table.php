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
        // PENTING: Pastikan tabel 'anggota' sudah ada di database sebelum ini dijalankan
        Schema::create('absensi', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('keterangan');
            $table->string('file_pdf')->nullable();
            $table->string('foto')->nullable();
            
            /**
             * uploaded_by merujuk ke id di tabel anggota.
             * onDelete('cascade') artinya jika anggota dihapus, 
             * data absensi miliknya juga otomatis terhapus (Menghindari Error 500).
             */
            $table->foreignId('uploaded_by')
                  ->constrained('anggota') 
                  ->onDelete('cascade'); 
            
            $table->timestamps(); // Ini akan membuat created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensi');
    }
};