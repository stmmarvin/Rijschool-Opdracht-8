<?php

namespace Tests\Unit;

use App\Models\Voertuig;
use App\Models\VoertuigInstructeur;
use App\Services\VoertuigToewijzingService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VoertuigToewijzingServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_toegewezen_voertuig_wordt_losgekoppeld_en_beschikbaar(): void
    {
        $this->seed(DatabaseSeeder::class);

        $toewijzing = VoertuigInstructeur::query()->where('VoertuigId', 10)->firstOrFail();

        $resultaat = app(VoertuigToewijzingService::class)->verwijderToewijzing($toewijzing);

        $this->assertTrue($resultaat);
        $this->assertFalse($toewijzing->fresh()->IsActief);
        $this->assertNull(Voertuig::query()->findOrFail(10)->actieveToewijzing);
        $this->assertTrue(Voertuig::query()->findOrFail(10)->IsActief);
    }

    public function test_niet_toegewezen_voertuig_kan_niet_worden_verwijderd(): void
    {
        $this->seed(DatabaseSeeder::class);

        $voertuig = Voertuig::query()->findOrFail(11);

        $resultaat = app(VoertuigToewijzingService::class)->verwijderVanafVoertuig($voertuig);

        $this->assertFalse($resultaat);
        $this->assertNull($voertuig->fresh()->actieveToewijzing);
    }
}
