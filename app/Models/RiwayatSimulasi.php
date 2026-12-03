<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatSimulasi extends Model
{
    protected $table = 'riwayat_simulasi';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'opsi_simulasi_id',
        'waktu_dikerjakan',
        'durasi_detik',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'opsi_simulasi_id' => 'integer',
            'waktu_dikerjakan' => 'datetime',
            'durasi_detik' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function opsiSimulasi(): BelongsTo
    {
        return $this->belongsTo(OpsiSimulasi::class, 'opsi_simulasi_id');
    }
}
