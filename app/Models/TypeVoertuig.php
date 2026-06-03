<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TypeVoertuig extends Model
{
    public $timestamps = false;

    protected $table = 'TypeVoertuig';

    protected $primaryKey = 'Id';

    protected $fillable = [
        'Id',
        'TypeVoertuig',
        'Rijbewijscategorie',
        'IsActief',
        'Opmerking',
        'DatumAangemaakt',
        'DatumGewijzigd',
    ];

    protected function casts(): array
    {
        return [
            'IsActief' => 'boolean',
            'DatumAangemaakt' => 'datetime',
            'DatumGewijzigd' => 'datetime',
        ];
    }

    public function voertuigen(): HasMany
    {
        return $this->hasMany(Voertuig::class, 'TypeVoertuigId');
    }
}
