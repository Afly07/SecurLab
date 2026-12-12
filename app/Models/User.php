<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Atribut yang diizinkan untuk mass assignment.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'email',
        'password',
        'peran',
        'nim',
        'angkatan',
        'jenis_kelamin',
        'persetujuan_etik',
        'pernah_prasurvei',
        'sudah_mk_keamanan',
    ];

    /**
     * Atribut yang disembunyikan saat serialisasi.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Konversi tipe atribut otomatis.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'angkatan' => 'integer',
            'persetujuan_etik' => 'datetime',
            'pernah_prasurvei' => 'boolean',
            'sudah_mk_keamanan' => 'boolean',
        ];
    }

    /**
     * Relasi ke seluruh riwayat pengerjaan simulasi milik pengguna.
     */
    public function riwayatSimulasi(): HasMany
    {
        return $this->hasMany(RiwayatSimulasi::class, 'user_id');
    }

    /**
     * Relasi ke seluruh jawaban kuesioner KAB (Pre-Test, Post-Test, & Retensi).
     */
    public function jawabanKab(): HasMany
    {
        return $this->hasMany(JawabanKab::class, 'user_id');
    }

    /**
     * Relasi 1:1 ke evaluasi System Usability Scale (SUS).
     */
    public function evaluasiSus(): HasOne
    {
        return $this->hasOne(EvaluasiSus::class, 'user_id');
    }

    /**
     * Periksa apakah pengguna berperan sebagai admin.
     */
    public function adalahAdmin(): bool
    {
        return $this->peran === 'admin';
    }

    /**
     * Periksa apakah pengguna berperan sebagai mahasiswa.
     */
    public function adalahMahasiswa(): bool
    {
        return $this->peran === 'mahasiswa';
    }

    /**
     * Periksa apakah mahasiswa telah menyelesaikan seluruh butir Pre-Test KAB aktif.
     */
    public function sudahPreTest(?int $targetJumlah = null): bool
    {
        $target = $targetJumlah ?? PertanyaanKab::query()->where('status_aktif', true)->count();

        if ($target === 0) {
            return false;
        }

        $terjawab = $this->jawabanKab()
            ->where('tahap', 'pre_test')
            ->whereHas('pertanyaanKab', fn ($q) => $q->where('status_aktif', true))
            ->count();

        return $terjawab >= $target;
    }

    /**
     * Hitung jumlah skenario simulasi aktif unik yang telah diselesaikan mahasiswa.
     */
    public function jumlahSimulasiSelesai(): int
    {
        return OpsiSimulasi::query()
            ->whereHas('skenarioSimulasi', fn ($q) => $q->where('status_aktif', true))
            ->whereHas('riwayatSimulasi', fn ($q) => $q->where('user_id', $this->id))
            ->distinct('skenario_simulasi_id')
            ->count('skenario_simulasi_id');
    }

    /**
     * Periksa apakah seluruh skenario simulasi aktif (misal 6/6) telah selesai.
     */
    public function sudahSelesaiSemuaSimulasi(?int $targetSkenario = null): bool
    {
        $target = $targetSkenario ?? SkenarioSimulasi::query()->where('status_aktif', true)->count();

        if ($target === 0) {
            return false;
        }

        return $this->jumlahSimulasiSelesai() >= $target;
    }

    /**
     * Periksa apakah mahasiswa telah menyelesaikan seluruh butir Post-Test KAB aktif.
     */
    public function sudahPostTest(?int $targetJumlah = null): bool
    {
        $target = $targetJumlah ?? PertanyaanKab::query()->where('status_aktif', true)->count();

        if ($target === 0) {
            return false;
        }

        $terjawab = $this->jawabanKab()
            ->where('tahap', 'post_test')
            ->whereHas('pertanyaanKab', fn ($q) => $q->where('status_aktif', true))
            ->count();

        return $terjawab >= $target;
    }

    /**
     * Periksa apakah mahasiswa telah menyelesaikan seluruh butir Post-Test Retensi KAB aktif.
     */
    public function sudahRetensi(?int $targetJumlah = null): bool
    {
        $target = $targetJumlah ?? PertanyaanKab::query()->where('status_aktif', true)->count();

        if ($target === 0) {
            return false;
        }

        $terjawab = $this->jawabanKab()
            ->where('tahap', 'retensi')
            ->whereHas('pertanyaanKab', fn ($q) => $q->where('status_aktif', true))
            ->count();

        return $terjawab >= $target;
    }

    /**
     * Periksa apakah mahasiswa telah mengisi evaluasi SUS.
     */
    public function sudahEvaluasiSus(): bool
    {
        return $this->evaluasiSus()->exists();
    }

    /**
     * Periksa apakah mahasiswa telah menuntaskan seluruh 5 tahapan inti.
     */
    public function sudahSelesaiSemuaTahap(?int $targetPertanyaan = null, ?int $targetSkenario = null): bool
    {
        return $this->sudahPreTest($targetPertanyaan)
            && $this->sudahSelesaiSemuaSimulasi($targetSkenario)
            && $this->sudahPostTest($targetPertanyaan)
            && $this->sudahEvaluasiSus();
    }
}
