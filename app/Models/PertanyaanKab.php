<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PertanyaanKab extends Model
{
    protected $table = 'pertanyaan_kab';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'kategori_ancaman_id',
        'kode_butir',
        'dimensi',
        'teks_pertanyaan',
        'urutan',
        'status_aktif',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'kategori_ancaman_id' => 'integer',
            'urutan' => 'integer',
            'status_aktif' => 'boolean',
        ];
    }

    public function kategoriAncaman(): BelongsTo
    {
        return $this->belongsTo(KategoriAncaman::class, 'kategori_ancaman_id');
    }

    public function jawabanKab(): HasMany
    {
        return $this->hasMany(JawabanKab::class, 'pertanyaan_kab_id');
    }
}
