<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JawabanKab extends Model
{
    protected $table = 'jawaban_kab';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'pertanyaan_kab_id',
        'tahap',
        'nilai_likert',
        'waktu_isi',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'pertanyaan_kab_id' => 'integer',
            'nilai_likert' => 'integer',
            'waktu_isi' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pertanyaanKab(): BelongsTo
    {
        return $this->belongsTo(PertanyaanKab::class, 'pertanyaan_kab_id');
    }
}
