# ERD

```mermaid
erDiagram
    TYPE_VOERTUIGEN ||--o{ VOERTUIGEN : heeft
    VOERTUIGEN ||--o{ VOERTUIG_INSTRUCTEUR : wordt_toegewezen
    INSTRUCTEURS ||--o{ VOERTUIG_INSTRUCTEUR : gebruikt

    TYPE_VOERTUIGEN {
        bigint id PK
        varchar type_voertuig
        varchar rijbewijscategorie
        bit is_actief
        varchar opmerking
        datetime datum_aangemaakt
        datetime datum_gewijzigd
    }

    INSTRUCTEURS {
        bigint id PK
        varchar voornaam
        varchar tussenvoegsel
        varchar achternaam
        varchar mobiel
        date datum_in_dienst
        tinyint aantal_sterren
        bit is_actief
        varchar opmerking
        datetime datum_aangemaakt
        datetime datum_gewijzigd
    }

    VOERTUIGEN {
        bigint id PK
        varchar kenteken
        varchar type
        date bouwjaar
        varchar brandstof
        bigint type_voertuig_id FK
        bit is_actief
        varchar opmerking
        datetime datum_aangemaakt
        datetime datum_gewijzigd
    }

    VOERTUIG_INSTRUCTEUR {
        bigint id PK
        bigint voertuig_id FK
        bigint instructeur_id FK
        date datum_toekenning
        bit is_actief
        varchar opmerking
        datetime datum_aangemaakt
        datetime datum_gewijzigd
    }
```
