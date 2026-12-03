<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel pertanyaan_kab.
     */
    public function up(): void
    {
        Schema::create('pertanyaan_kab', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_ancaman_id')
                ->nullable()
                ->constrained('kategori_ancaman')
                ->nullOnDelete();
            $table->string('kode_butir', 10)->unique();
            $table->enum('dimensi', ['knowledge', 'attitude', 'behavior']);
            $table->text('teks_pertanyaan');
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
        Schema::dropIfExists('pertanyaan_kab');
    }
};
