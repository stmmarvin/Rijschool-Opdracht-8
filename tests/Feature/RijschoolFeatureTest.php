<?php

namespace Tests\Feature;

use App\Models\Voertuig;
use App\Models\VoertuigInstructeur;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RijschoolFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_instructeurs_worden_gesorteerd_op_sterren_en_gepagineerd(): void
    {
        $response = $this->get(route('instructeurs.index'));

        $response->assertOk();
        $response->assertSeeInOrder(['Mohammed El Yassidi', 'Bert Van Sali']);
        $response->assertSee('Yoeri Van Veen');
        $response->assertDontSee('Leroy Boerhaven');
    }

    public function test_instructeurdetail_toont_voertuigen_op_rijbewijscategorie_aflopend(): void
    {
        $response = $this->get(route('instructeurs.voertuigen', 1));

        $response->assertOk();
        $response->assertSeeInOrder(['Scania', 'Mercedes', 'Piaggio ZIP']);
    }

    public function test_alle_voertuigen_worden_gesorteerd_op_bouwjaar_en_achternaam(): void
    {
        $response = $this->get(route('voertuigen.index'));

        $response->assertOk();
        $response->assertSeeInOrder(['Mercedes', 'Renault', 'Kymco', 'Vespa']);
    }

    public function test_toegewezen_voertuig_verwijderen_geeft_succesmelding(): void
    {
        $response = $this->delete(route('voertuigen.destroy', 10));

        $response->assertRedirect(route('voertuigen.index'));
        $response->assertSessionHas('status', 'Het door u geselecteerde voertuig is verwijderd');
        $this->assertFalse(VoertuigInstructeur::query()->where('VoertuigId', 10)->firstOrFail()->IsActief);
    }

    public function test_niet_toegewezen_voertuig_verwijderen_geeft_foutmelding(): void
    {
        $response = $this->delete(route('voertuigen.destroy', 11));

        $response->assertRedirect(route('voertuigen.index'));
        $response->assertSessionHas('error', 'Het door u geselecteerde voertuig staat op non actief en kan niet worden verwijderd');
        $this->assertNull(Voertuig::query()->findOrFail(11)->actieveToewijzing);
    }
}
