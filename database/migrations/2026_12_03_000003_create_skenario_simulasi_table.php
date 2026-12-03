<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel skenario_simulasi.
     */
    public function up(): void
    {
        Schema::create('skenario_simulasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_ancaman_id')
                ->constrained('kategori_ancaman')
                ->restrictOnDelete();
            $table->string('kode_skenario', 20)->unique();
            $table->string('judul_skenario', 150);
            $table->enum('tipe_tampilan', ['pesan_chat', 'halaman_login', 'uji_sandi', 'privasi_akun']);
            $table->string('pengirim_tiruan', 120)->nullable();
            $table->string('url_tiruan', 255)->nullable();
            $table->text('narasi_kasus');
            $table->text('catatan_indikator');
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
        Schema::dropIfExists('skenario_simulasi');
    }
};
