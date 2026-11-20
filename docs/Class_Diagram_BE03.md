# Class Diagram – BE-opdracht 03

**Status:** concept; er is geen origineel schoolformat in de repository aangetroffen.

```mermaid
classDiagram
    class WijzigLeverancierController {
        +index(service) View
        +show(leverancierId, service) View
        +edit(leverancierId, service) View
        +update(request, leverancierId, service) RedirectResponse
        +melding(leverancierId) View
    }

    class LeverancierBeheerService {
        +paginate() LengthAwarePaginator
        +find(leverancierId) stdClass
        +update(leverancierId, gegevens) void
    }

    class UpdateLeverancierRequest {
        +authorize() bool
        +rules() array
    }

    class Leverancier {
        +Id
        +Naam
        +ContactPersoon
        +LeverancierNummer
        +Mobiel
        +ContactId
        +contact() BelongsTo
    }

    class Contact {
        +Id
        +ContactPersoon
        +Straatnaam
        +Huisnummer
        +Postcode
        +Stad
        +leveranciers() HasMany
    }

    class LeverancierUpdateFailed

    WijzigLeverancierController --> LeverancierBeheerService
    WijzigLeverancierController --> UpdateLeverancierRequest
    LeverancierBeheerService --> Leverancier
    LeverancierBeheerService --> Contact
    LeverancierBeheerService ..> LeverancierUpdateFailed
    Leverancier "0..*" --> "0..1" Contact : ContactId
```

De controller verzorgt HTTP-verzoeken en responses; de service voert de databasebewerkingen uit. Op MySQL roept de service de BE03 Stored Procedures aan met Laravel's PDO-configuratie en gebonden parameters.
