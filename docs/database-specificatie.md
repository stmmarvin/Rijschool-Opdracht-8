# Database Specificatie Tabellen

## TypeVoertuig

| Kolom naam | Datatype | Lengte | Nullable | Opmerking |
| --- | --- | --- | --- | --- |
| Id | BIGINT UNSIGNED | 20 | Nee | PK |
| TypeVoertuig | VARCHAR | 50 | Nee | Soort voertuig |
| Rijbewijscategorie | VARCHAR | 5 | Nee | B, C, D of AM |
| IsActief | BIT | 1 | Nee | Systeemveld |
| Opmerking | VARCHAR | 250 | Ja | Systeemveld |
| DatumAangemaakt | DATETIME | 6 | Nee | Systeemveld |
| DatumGewijzigd | DATETIME | 6 | Nee | Systeemveld |

## Instructeur

| Kolom naam | Datatype | Lengte | Nullable | Opmerking |
| --- | --- | --- | --- | --- |
| Id | BIGINT UNSIGNED | 20 | Nee | PK |
| Voornaam | VARCHAR | 50 | Nee | Voornaam instructeur |
| Tussenvoegsel | VARCHAR | 20 | Ja | Tussenvoegsel |
| Achternaam | VARCHAR | 50 | Nee | Achternaam instructeur |
| Mobiel | VARCHAR | 20 | Nee | Mobiel nummer |
| DatumInDienst | DATE | 10 | Nee | Datum in dienst |
| AantalSterren | TINYINT UNSIGNED | 3 | Nee | Waarde 1 t/m 5 |
| IsActief | BIT | 1 | Nee | Systeemveld |
| Opmerking | VARCHAR | 250 | Ja | Systeemveld |
| DatumAangemaakt | DATETIME | 6 | Nee | Systeemveld |
| DatumGewijzigd | DATETIME | 6 | Nee | Systeemveld |

## Voertuig

| Kolom naam | Datatype | Lengte | Nullable | Opmerking |
| --- | --- | --- | --- | --- |
| Id | BIGINT UNSIGNED | 20 | Nee | PK |
| Kenteken | VARCHAR | 12 | Nee | Uniek |
| Type | VARCHAR | 50 | Nee | Model/type |
| Bouwjaar | DATE | 10 | Nee | Datum uit opdracht |
| Brandstof | VARCHAR | 20 | Nee | Brandstofsoort |
| TypeVoertuigId | BIGINT UNSIGNED | 20 | Nee | FK TypeVoertuig |
| IsActief | BIT | 1 | Nee | Systeemveld |
| Opmerking | VARCHAR | 250 | Ja | Systeemveld |
| DatumAangemaakt | DATETIME | 6 | Nee | Systeemveld |
| DatumGewijzigd | DATETIME | 6 | Nee | Systeemveld |

## VoertuigInstructeur

| Kolom naam | Datatype | Lengte | Nullable | Opmerking |
| --- | --- | --- | --- | --- |
| Id | BIGINT UNSIGNED | 20 | Nee | PK |
| VoertuigId | BIGINT UNSIGNED | 20 | Nee | FK Voertuig |
| InstructeurId | BIGINT UNSIGNED | 20 | Nee | FK Instructeur |
| DatumToekenning | DATE | 10 | Nee | Datum waarop voertuig is toegewezen |
| IsActief | BIT | 1 | Nee | Actieve toewijzing |
| Opmerking | VARCHAR | 250 | Ja | Systeemveld |
| DatumAangemaakt | DATETIME | 6 | Nee | Systeemveld |
| DatumGewijzigd | DATETIME | 6 | Nee | Systeemveld |
