<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Destinasi extends Model
{
    protected $table = 'destinasis';
    protected $guarded = ['id'];

    public const KATEGORI_LIST = [
        'Alam',
        'Hiburan',
        'Budaya & Edukasi',
        'Kuliner',
        'Religi',
    ];

    public function penilaians(): HasMany
    {
        return $this->hasMany(Penilaian::class, 'destinasi_id');
    }
}
