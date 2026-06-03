<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('TypeVoertuig', function (Blueprint $table) {
            $table->id('Id');
            $table->string('TypeVoertuig', 50);
            $table->string('Rijbewijscategorie', 5);
            $table->boolean('IsActief')->default(true);
            $table->string('Opmerking', 250)->nullable();
            $table->dateTime('DatumAangemaakt', 6);
            $table->dateTime('DatumGewijzigd', 6);
        });

        Schema::create('Instructeur', function (Blueprint $table) {
            $table->id('Id');
            $table->string('Voornaam', 50);
            $table->string('Tussenvoegsel', 20)->nullable();
            $table->string('Achternaam', 50);
            $table->string('Mobiel', 20);
            $table->date('DatumInDienst');
            $table->string('AantalSterren', 5);
            $table->boolean('IsActief')->default(true);
            $table->string('Opmerking', 250)->nullable();
            $table->dateTime('DatumAangemaakt', 6);
            $table->dateTime('DatumGewijzigd', 6);
        });

        Schema::create('Voertuig', function (Blueprint $table) {
            $table->id('Id');
            $table->string('Kenteken', 12)->unique();
            $table->string('Type', 50);
            $table->date('Bouwjaar');
            $table->string('Brandstof', 20);
            $table->unsignedBigInteger('TypeVoertuigId');
            $table->boolean('IsActief')->default(true);
            $table->string('Opmerking', 250)->nullable();
            $table->dateTime('DatumAangemaakt', 6);
            $table->dateTime('DatumGewijzigd', 6);

            $table->foreign('TypeVoertuigId')->references('Id')->on('TypeVoertuig');
        });

        Schema::create('VoertuigInstructeur', function (Blueprint $table) {
            $table->id('Id');
            $table->unsignedBigInteger('VoertuigId');
            $table->unsignedBigInteger('InstructeurId');
            $table->date('DatumToekenning');
            $table->boolean('IsActief')->default(true);
            $table->string('Opmerking', 250)->nullable();
            $table->dateTime('DatumAangemaakt', 6);
            $table->dateTime('DatumGewijzigd', 6);

            $table->foreign('VoertuigId')->references('Id')->on('Voertuig');
            $table->foreign('InstructeurId')->references('Id')->on('Instructeur');
        });

        if (DB::connection()->getDriverName() === 'mysql') {
            DB::unprepared('DROP PROCEDURE IF EXISTS sp_verwijder_voertuig_toewijzing');
            DB::unprepared(
                "CREATE PROCEDURE sp_verwijder_voertuig_toewijzing(IN p_toewijzing_id INT)
                BEGIN
                    UPDATE VoertuigInstructeur
                    SET IsActief = 0,
                        Opmerking = 'Voertuig verwijderd uit toewijzing',
                        DatumGewijzigd = NOW(6)
                    WHERE Id = p_toewijzing_id
                      AND IsActief = 1;
                END"
            );
        }
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() === 'mysql') {
            DB::unprepared('DROP PROCEDURE IF EXISTS sp_verwijder_voertuig_toewijzing');
        }

        Schema::dropIfExists('VoertuigInstructeur');
        Schema::dropIfExists('Voertuig');
        Schema::dropIfExists('Instructeur');
        Schema::dropIfExists('TypeVoertuig');
    }
};
