<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel jawaban_kab.
     */
    public function up(): void
    {
        Schema::create('jawaban_kab', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('pertanyaan_kab_id')
                ->constrained('pertanyaan_kab')
                ->restrictOnDelete();
            $table->enum('tahap', ['pre_test', 'post_test']);
            $table->unsignedTinyInteger('nilai_likert');
            $table->timestamp('waktu_isi');
            $table->timestamps();

            $table->unique(['user_id', 'pertanyaan_kab_id', 'tahap'], 'U1');
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('jawaban_kab');
    }
};
