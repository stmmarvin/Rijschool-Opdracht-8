<?php

namespace App\Services;

use App\Models\Voertuig;
use App\Models\VoertuigInstructeur;
use Illuminate\Support\Facades\DB;

class VoertuigToewijzingService
{
    public function verwijderToewijzing(VoertuigInstructeur $toewijzing): bool
    {
        if (! $toewijzing->IsActief) {
            return false;
        }

        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement('CALL sp_verwijder_voertuig_toewijzing(?)', [$toewijzing->Id]);

            return true;
        }

        $toewijzing->forceFill([
            'IsActief' => false,
            'Opmerking' => 'Voertuig verwijderd uit toewijzing',
            'DatumGewijzigd' => now(),
        ])->save();

        return true;
    }

    public function verwijderVanafVoertuig(Voertuig $voertuig): bool
    {
        $toewijzing = $voertuig->actieveToewijzing()->first();

        if (! $toewijzing) {
            return false;
        }

        return $this->verwijderToewijzing($toewijzing);
    }
}
