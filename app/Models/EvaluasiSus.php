<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvaluasiSus extends Model
{
    protected $table = 'evaluasi_sus';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'p1',
        'p2',
        'p3',
        'p4',
        'p5',
        'p6',
        'p7',
        'p8',
        'p9',
        'p10',
        'komentar_saran',
        'waktu_isi',
    ];

    /**
     * @var list<string>
     */
    protected $appends = [
        'skor_sus',
        'kategori_kelayakan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'p1' => 'integer',
            'p2' => 'integer',
            'p3' => 'integer',
            'p4' => 'integer',
            'p5' => 'integer',
            'p6' => 'integer',
            'p7' => 'integer',
            'p8' => 'integer',
            'p9' => 'integer',
            'p10' => 'integer',
            'waktu_isi' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Hitung skor System Usability Scale (0 - 100) sesuai standar Brooke.
     *
     * @return Attribute<float, never>
     */
    protected function skorSus(): Attribute
    {
        return Attribute::make(
            get: function (): float {
                $ganjil = ($this->p1 - 1) + ($this->p3 - 1) + ($this->p5 - 1) + ($this->p7 - 1) + ($this->p9 - 1);
                $genap = (5 - $this->p2) + (5 - $this->p4) + (5 - $this->p6) + (5 - $this->p8) + (5 - $this->p10);

                return ($ganjil + $genap) * 2.5;
            },
        );
    }

    /**
     * Tentukan kategori kelayakan berdasarkan skor SUS.
     *
     * @return Attribute<string, never>
     */
    protected function kategoriKelayakan(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                $skor = $this->skor_sus;

                if ($skor > 70) {
                    return 'Acceptable';
                }

                if ($skor >= 50) {
                    return 'Marginal';
                }

                return 'Not Acceptable';
            },
        );
    }
}
