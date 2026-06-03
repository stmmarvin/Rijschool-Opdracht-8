<?php

namespace App\Http\Controllers;

use App\Models\Instructeur;
use App\Models\VoertuigInstructeur;
use App\Services\VoertuigToewijzingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InstructeurController extends Controller
{
    public function index(): View
    {
        $instructeurs = Instructeur::query()
            ->where('IsActief', true)
            ->withCount(['actieveVoertuigInstructeurs as voertuigen_count'])
            ->orderByRaw('CHAR_LENGTH(AantalSterren) DESC')
            ->orderBy('Achternaam')
            ->paginate(4);

        return view('instructeurs.index', compact('instructeurs'));
    }

    public function voertuigen(Instructeur $instructeur): View
    {
        $toewijzingen = $instructeur->actieveVoertuigInstructeurs()
            ->with(['voertuig.typeVoertuig'])
            ->join('Voertuig', 'VoertuigInstructeur.VoertuigId', '=', 'Voertuig.Id')
            ->join('TypeVoertuig', 'Voertuig.TypeVoertuigId', '=', 'TypeVoertuig.Id')
            ->orderByDesc('TypeVoertuig.Rijbewijscategorie')
            ->select('VoertuigInstructeur.*')
            ->paginate(4);

        return view('instructeurs.voertuigen', compact('instructeur', 'toewijzingen'));
    }

    public function destroyVoertuig(
        Instructeur $instructeur,
        VoertuigInstructeur $toewijzing,
        VoertuigToewijzingService $service
    ): RedirectResponse {
        abort_unless($toewijzing->InstructeurId === $instructeur->Id, 404);

        $service->verwijderToewijzing($toewijzing);

        return redirect()
            ->route('instructeurs.voertuigen', $instructeur)
            ->with('status', 'Het door u geselecteerde voertuig is verwijderd')
            ->with('redirect_after', route('instructeurs.voertuigen', $instructeur));
    }
}
