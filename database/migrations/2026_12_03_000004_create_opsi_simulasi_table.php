<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel opsi_simulasi.
     */
    public function up(): void
    {
        Schema::create('opsi_simulasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('skenario_simulasi_id')
                ->constrained('skenario_simulasi')
                ->cascadeOnDelete();
            $table->char('label_opsi', 1);
            $table->string('teks_tindakan', 255);
            $table->boolean('adalah_benar')->default(false);
            $table->unsignedTinyInteger('bobot_skor')->default(0);
            $table->text('penjelasan_umpan_balik');
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('opsi_simulasi');
    }
};
