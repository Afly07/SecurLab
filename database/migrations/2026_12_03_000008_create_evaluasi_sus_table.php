<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel evaluasi_sus (tanpa kolom skor turunan).
     */
    public function up(): void
    {
        Schema::create('evaluasi_sus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();
            $table->unsignedTinyInteger('p1');
            $table->unsignedTinyInteger('p2');
            $table->unsignedTinyInteger('p3');
            $table->unsignedTinyInteger('p4');
            $table->unsignedTinyInteger('p5');
            $table->unsignedTinyInteger('p6');
            $table->unsignedTinyInteger('p7');
            $table->unsignedTinyInteger('p8');
            $table->unsignedTinyInteger('p9');
            $table->unsignedTinyInteger('p10');
            $table->text('komentar_saran')->nullable();
            $table->timestamp('waktu_isi');
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluasi_sus');
    }
};
