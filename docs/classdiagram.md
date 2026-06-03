# Classdiagram

```mermaid
classDiagram
    Controller <|-- InstructeurController
    Controller <|-- VoertuigController
    Model <|-- Instructeur
    Model <|-- Voertuig
    Model <|-- TypeVoertuig
    Model <|-- VoertuigInstructeur

    class InstructeurController {
        +index() View
        +voertuigen(Instructeur) View
        +destroyVoertuig(Instructeur, VoertuigInstructeur, VoertuigToewijzingService) RedirectResponse
    }

    class VoertuigController {
        +index() View
        +destroy(Voertuig, VoertuigToewijzingService) RedirectResponse
    }

    class VoertuigToewijzingService {
        +verwijderToewijzing(VoertuigInstructeur) bool
        +verwijderVanafVoertuig(Voertuig) bool
    }

    class Instructeur {
        +voertuigInstructeurs()
        +actieveVoertuigInstructeurs()
        +getVolledigeNaamAttribute() string
        +getSterrenAttribute() string
    }

    class Voertuig {
        +typeVoertuig()
        +voertuigInstructeurs()
        +actieveToewijzing()
    }

    class TypeVoertuig {
        +voertuigen()
    }

    class VoertuigInstructeur {
        +voertuig()
        +instructeur()
    }

    Instructeur "1" --> "*" VoertuigInstructeur
    Voertuig "1" --> "*" VoertuigInstructeur
    TypeVoertuig "1" --> "*" Voertuig
    InstructeurController --> VoertuigToewijzingService
    VoertuigController --> VoertuigToewijzingService
```
