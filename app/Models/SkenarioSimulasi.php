<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SkenarioSimulasi extends Model
{
    protected $table = 'skenario_simulasi';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'kategori_ancaman_id',
        'kode_skenario',
        'judul_skenario',
        'tipe_tampilan',
        'pengirim_tiruan',
        'url_tiruan',
        'narasi_kasus',
        'catatan_indikator',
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

    public function opsiSimulasi(): HasMany
    {
        return $this->hasMany(OpsiSimulasi::class, 'skenario_simulasi_id')->orderBy('label_opsi');
    }
}
