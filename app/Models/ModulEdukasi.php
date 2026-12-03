<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ModulEdukasi extends Model
{
    protected $table = 'modul_edukasi';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'kategori_ancaman_id',
        'judul_modul',
        'slug',
        'ringkasan',
        'konten_materi',
        'estimasi_menit',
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
            'estimasi_menit' => 'integer',
            'urutan' => 'integer',
            'status_aktif' => 'boolean',
        ];
    }

    public function kategoriAncaman(): BelongsTo
    {
        return $this->belongsTo(KategoriAncaman::class, 'kategori_ancaman_id');
    }
}
