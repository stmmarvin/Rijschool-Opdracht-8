<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Instructeur extends Model
{
    public $timestamps = false;

    protected $table = 'Instructeur';

    protected $primaryKey = 'Id';

    protected $fillable = [
        'Id',
        'Voornaam',
        'Tussenvoegsel',
        'Achternaam',
        'Mobiel',
        'DatumInDienst',
        'AantalSterren',
        'IsActief',
        'Opmerking',
        'DatumAangemaakt',
        'DatumGewijzigd',
    ];

    protected function casts(): array
    {
        return [
            'DatumInDienst' => 'date',
            'IsActief' => 'boolean',
            'DatumAangemaakt' => 'datetime',
            'DatumGewijzigd' => 'datetime',
        ];
    }

    public function voertuigInstructeurs(): HasMany
    {
        return $this->hasMany(VoertuigInstructeur::class, 'InstructeurId');
    }

    public function actieveVoertuigInstructeurs(): HasMany
    {
        return $this->voertuigInstructeurs()->where('VoertuigInstructeur.IsActief', true);
    }

    public function getVolledigeNaamAttribute(): string
    {
        return collect([$this->Voornaam, $this->Tussenvoegsel, $this->Achternaam])
            ->filter()
            ->implode(' ');
    }

    public function getSterrenAttribute(): string
    {
        return $this->AantalSterren;
    }
}
