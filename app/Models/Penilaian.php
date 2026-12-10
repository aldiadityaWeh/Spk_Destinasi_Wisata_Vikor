<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penilaian extends Model
{
    protected $table = 'penilaians';
    protected $guarded = ['id'];

    protected $casts = [
        'nilai' => 'float',
    ];

    public function destinasi(): BelongsTo
    {
        return $this->belongsTo(Destinasi::class, 'destinasi_id');
    }

    public function kriteria(): BelongsTo
    {
        return $this->belongsTo(Kriteria::class, 'kriteria_id');
    }

    // Menghilangkan nol berlebih saat tampil di UI (15000.0000 -> 15000, 4.5000 -> 4.5)
    public function getNilaiBersihAttribute(): string
    {
        return rtrim(rtrim(number_format($this->nilai, 4, '.', ''), '0'), '.');
    }
}
