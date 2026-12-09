# Class-diagram BE04

```mermaid
classDiagram
    class AllergenenOverzichtController {
        -AllergenenOverzicht overzicht
        -Paginering paginering
        -int PER_PAGINA
        +__construct(AllergenenOverzicht overzicht, Paginering paginering)
        +index(Request request) View
        +leveranciers(Request request, string productId) View
        -nummer(mixed waarde, bool optioneel, string melding) int?
        -controleerAllergeen(array allergenen, int? id) void
        -controleerPagina(int pagina, int aantal) void
        -paginator(Request request, array records, int aantal, int pagina) LengthAwarePaginator
        -databaseFout(QueryException|PDOException exception) never
    }
    class AllergenenOverzicht {
        +allergenen() array
        +product(int id) stdClass?
        +aantalProducten(int? allergeenId) int
        +producten(int? allergeenId, int limiet, int offset) array
        +aantalLeveranciers(int productId) int
        +leveranciers(int productId, int limiet, int offset) array
        -productenQuery(int? allergeenId) Builder
        -leveranciersQuery(int productId) Builder
        -gebruiktMysql() bool
        -procedure(string naam, array parameters) array
    }
    class Paginering {
        +aantalPaginas(int aantal, int perPagina) int
        +offset(int pagina, int perPagina) int
    }
    class Model
    class Controller
    Controller <|-- AllergenenOverzichtController
    Model <|-- AllergenenOverzicht
    AllergenenOverzichtController --> AllergenenOverzicht
    AllergenenOverzichtController --> Paginering
```

Op MySQL gebruikt het model voorbereide PDO-aanroepen van de BE04-procedures.
De SQLite-querybuilder ondersteunt de bestaande geïsoleerde tests.
