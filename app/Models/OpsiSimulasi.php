<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OpsiSimulasi extends Model
{
    protected $table = 'opsi_simulasi';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'skenario_simulasi_id',
        'label_opsi',
        'teks_tindakan',
        'adalah_benar',
        'bobot_skor',
        'penjelasan_umpan_balik',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'skenario_simulasi_id' => 'integer',
            'adalah_benar' => 'boolean',
            'bobot_skor' => 'integer',
        ];
    }

    public function skenarioSimulasi(): BelongsTo
    {
        return $this->belongsTo(SkenarioSimulasi::class, 'skenario_simulasi_id');
    }

    public function riwayatSimulasi(): HasMany
    {
        return $this->hasMany(RiwayatSimulasi::class, 'opsi_simulasi_id');
    }
}
