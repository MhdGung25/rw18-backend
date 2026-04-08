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
    Schema::create('dokumentasi', function (Blueprint $table) {
        $table->id();
        // Relasi ke tabel kegiatan
        $table->foreignId('kegiatan_id')->constrained('kegiatan')->onDelete('cascade');
        $table->string('file_foto');
        $table->string('keterangan')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dokumentasi');
    }
};
