<?php

namespace App\Http\Controllers;

use App\Models\Voertuig;
use App\Services\VoertuigToewijzingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VoertuigController extends Controller
{
    public function index(): View
    {
        $voertuigen = Voertuig::query()
            ->with(['typeVoertuig', 'actieveToewijzing.instructeur'])
            ->leftJoin('VoertuigInstructeur', function ($join): void {
                $join->on('Voertuig.Id', '=', 'VoertuigInstructeur.VoertuigId')
                    ->where('VoertuigInstructeur.IsActief', true);
            })
            ->leftJoin('Instructeur', 'VoertuigInstructeur.InstructeurId', '=', 'Instructeur.Id')
            ->select('Voertuig.*')
            ->orderByDesc('Voertuig.Bouwjaar')
            ->orderByDesc('Instructeur.Achternaam')
            ->paginate(4);

        return view('voertuigen.index', compact('voertuigen'));
    }

    public function destroy(Voertuig $voertuig, VoertuigToewijzingService $service): RedirectResponse
    {
        if (! $service->verwijderVanafVoertuig($voertuig)) {
            return redirect()
                ->route('voertuigen.index')
                ->with('error', 'Het door u geselecteerde voertuig staat op non actief en kan niet worden verwijderd');
        }

        return redirect()
            ->route('voertuigen.index')
            ->with('status', 'Het door u geselecteerde voertuig is verwijderd')
            ->with('redirect_after', route('voertuigen.index'));
    }
}
