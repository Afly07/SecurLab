<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriAncaman extends Model
{
    protected $table = 'kategori_ancaman';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'kode_kategori',
        'nama_kategori',
        'deskripsi',
        'urutan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
        ];
    }

    public function modulEdukasi(): HasMany
    {
        return $this->hasMany(ModulEdukasi::class, 'kategori_ancaman_id');
    }

    public function skenarioSimulasi(): HasMany
    {
        return $this->hasMany(SkenarioSimulasi::class, 'kategori_ancaman_id');
    }

    public function pertanyaanKab(): HasMany
    {
        return $this->hasMany(PertanyaanKab::class, 'kategori_ancaman_id');
    }
}
