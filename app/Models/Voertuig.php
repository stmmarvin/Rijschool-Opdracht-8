<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Voertuig extends Model
{
    public $timestamps = false;

    protected $table = 'Voertuig';

    protected $primaryKey = 'Id';

    protected $fillable = [
        'Id',
        'Kenteken',
        'Type',
        'Bouwjaar',
        'Brandstof',
        'TypeVoertuigId',
        'IsActief',
        'Opmerking',
        'DatumAangemaakt',
        'DatumGewijzigd',
    ];

    protected function casts(): array
    {
        return [
            'Bouwjaar' => 'date',
            'IsActief' => 'boolean',
            'DatumAangemaakt' => 'datetime',
            'DatumGewijzigd' => 'datetime',
        ];
    }

    public function typeVoertuig(): BelongsTo
    {
        return $this->belongsTo(TypeVoertuig::class, 'TypeVoertuigId');
    }

    public function voertuigInstructeurs(): HasMany
    {
        return $this->hasMany(VoertuigInstructeur::class, 'VoertuigId');
    }

    public function actieveToewijzing(): HasOne
    {
        return $this->hasOne(VoertuigInstructeur::class, 'VoertuigId')->where('VoertuigInstructeur.IsActief', true);
    }
}
