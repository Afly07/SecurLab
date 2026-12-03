<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel riwayat_simulasi (3NF tanpa skenario_simulasi_id).
     */
    public function up(): void
    {
        Schema::create('riwayat_simulasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('opsi_simulasi_id')
                ->constrained('opsi_simulasi')
                ->restrictOnDelete();
            $table->timestamp('waktu_dikerjakan');
            $table->unsignedSmallInteger('durasi_detik')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'opsi_simulasi_id'], 'U2');
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_simulasi');
    }
};
