# Testplan Feature 2

| Testcase | Scenario | Voorwaarde | Actie | Verwacht resultaat |
| --- | --- | --- | --- | --- |
| TC01 | Instructeurs in dienst | Seeddata staat in database | Open `/instructeurs` | Instructeurs staan op aantal sterren aflopend, max 4 per pagina |
| TC02 | Gebruikte voertuigen | Mohammed El Yassidi heeft actieve voertuigen | Open voertuig-icoon bij Mohammed | Voertuigen staan op rijbewijscategorie aflopend, max 4 per pagina |
| TC03 | Succes verwijderen via instructeur | Vespa is toegewezen aan Mohammed | Klik verwijderen bij Vespa | Succesmelding verschijnt, na 3 seconden terug naar detailpagina, Vespa is niet meer toegewezen |
| TC04 | Alle voertuigen | Seeddata staat in database | Open `/voertuigen` | Voertuigen staan op bouwjaar aflopend en daarna achternaam aflopend, max 4 per pagina |
| TC05 | Succes verwijderen via alle voertuigen | Voertuig is toegewezen | Klik kruis-icoon | Succesmelding verschijnt, na 3 seconden terug naar alle voertuigen |
| TC06 | Unhappy flow | Voertuig is niet toegewezen | Klik kruis-icoon | Foutmelding verschijnt en verdwijnt na 3 seconden |
| TC07 | Unit test toegewezen voertuig | Toewijzing bestaat | Roep service aan | Toewijzing wordt non-actief |
| TC08 | Unit test niet-toegewezen voertuig | Geen actieve toewijzing | Roep service aan | Service retourneert false |
