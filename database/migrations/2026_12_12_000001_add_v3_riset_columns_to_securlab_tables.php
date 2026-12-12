<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Migrasi aditif SecurLab v3.0 (Proposal FINAL-v5): variabel kontrol, instrumen KAB objektif/reverse-coded, & tahap retensi.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('pernah_prasurvei')->default(false)->after('persetujuan_etik');
            $table->boolean('sudah_mk_keamanan')->default(false)->after('pernah_prasurvei');
        });

        Schema::table('pertanyaan_kab', function (Blueprint $table) {
            $table->string('tipe_jawaban', 20)->default('likert_5')->after('dimensi');
            $table->boolean('kunci_benar')->nullable()->after('tipe_jawaban');
            $table->boolean('skor_terbalik')->default(false)->after('kunci_benar');
            $table->string('area_fokus_haisq', 60)->nullable()->after('skor_terbalik');
        });

        Schema::table('jawaban_kab', function (Blueprint $table) {
            $table->string('tahap', 20)->change();
        });
    }

    /**
     * Batalkan migrasi aditif v3.0.
     */
    public function down(): void
    {
        Schema::table('jawaban_kab', function (Blueprint $table) {
            $table->enum('tahap', ['pre_test', 'post_test'])->change();
        });

        Schema::table('pertanyaan_kab', function (Blueprint $table) {
            $table->dropColumn(['tipe_jawaban', 'kunci_benar', 'skor_terbalik', 'area_fokus_haisq']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['pernah_prasurvei', 'sudah_mk_keamanan']);
        });
    }
};
