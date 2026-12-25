<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\SubKriteria;

class Kriteria extends Model
{
    protected $table = 'kriterias';
    protected $guarded = ['id'];

    protected $casts = [
        'bobot' => 'float',
    ];

    public function penilaians(): HasMany
    {
        return $this->hasMany(Penilaian::class, 'kriteria_id');
    }

    // Konversi bobot persen (0.01 - 100) ke desimal (0.0001 - 1) untuk rumus VIKOR
    public function getBobotDesimalAttribute(): float
    {
        return $this->bobot / 100;
    }

    public function subKriterias(): HasMany
    {
        return $this->hasMany(SubKriteria::class)->orderBy('nilai');
    }
}
