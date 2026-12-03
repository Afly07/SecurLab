<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel modul_edukasi.
     */
    public function up(): void
    {
        Schema::create('modul_edukasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_ancaman_id')
                ->constrained('kategori_ancaman')
                ->restrictOnDelete();
            $table->string('judul_modul', 150);
            $table->string('slug', 160)->unique();
            $table->text('ringkasan');
            $table->longText('konten_materi');
            $table->unsignedTinyInteger('estimasi_menit')->default(5);
            $table->unsignedTinyInteger('urutan')->default(1);
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('modul_edukasi');
    }
};
