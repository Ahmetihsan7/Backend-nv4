<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use PDO;
use stdClass;

class AllergenenOverzicht extends Model
{
    /** @return array<int, stdClass> */
    public function allergenen(): array
    {
        if ($this->gebruiktMysql()) {
            return $this->procedure('sp_Be04_Allergenen', []);
        }

        return DB::table('Allergeen')->where('IsActief', 1)->orderBy('Naam')->orderBy('Id')->get(['Id', 'Naam'])->all();
    }

    public function product(int $id): ?stdClass
    {
        if ($this->gebruiktMysql()) {
            return $this->procedure('sp_Be04_Product', [$id])[0] ?? null;
        }

        return DB::table('Product')->where('Id', $id)->where('IsActief', 1)->first(['Id', 'Naam']);
    }

    public function aantalProducten(?int $allergeenId): int
    {
        if ($this->gebruiktMysql()) {
            return (int) $this->procedure('sp_Be04_AllergenenAantal', [$allergeenId])[0]->Aantal;
        }

        return $this->productenQuery($allergeenId)->distinct()->count('p.Id');
    }

    /** @return array<int, stdClass> */
    public function producten(?int $allergeenId, int $limiet, int $offset): array
    {
        if ($this->gebruiktMysql()) {
            return $this->procedure('sp_Be04_AllergenenProducten', [$allergeenId, $limiet, $offset]);
        }

        $voorraad = DB::table('Magazijn')->where('IsActief', 1)
            ->selectRaw('ProductId, SUM(AantalAanwezig) AS AantalAanwezig')->groupBy('ProductId');

        return $this->productenQuery($allergeenId)
            ->leftJoinSub($voorraad, 'm', 'm.ProductId', '=', 'p.Id')
            ->selectRaw('p.Id as ProductId, p.Naam as ProductNaam, GROUP_CONCAT(DISTINCT a.Naam) as AllergeenNaam, GROUP_CONCAT(DISTINCT a.Omschrijving) as Omschrijving, m.AantalAanwezig')
            ->groupBy('p.Id', 'p.Naam', 'm.AantalAanwezig')
            ->orderBy('p.Naam')->orderBy('p.Id')
            ->limit($limiet)->offset($offset)->get()->all();
    }

    public function aantalLeveranciers(int $productId): int
    {
        if ($this->gebruiktMysql()) {
            return (int) $this->procedure('sp_Be04_LeveranciersAantal', [$productId])[0]->Aantal;
        }

        return $this->leveranciersQuery($productId)->distinct()->count('l.Id');
    }

    /** @return array<int, stdClass> */
    public function leveranciers(int $productId, int $limiet, int $offset): array
    {
        if ($this->gebruiktMysql()) {
            return $this->procedure('sp_Be04_Leveranciers', [$productId, $limiet, $offset]);
        }

        return $this->leveranciersQuery($productId)
            ->leftJoin('Contact as c', function ($join): void {
                $join->on('c.Id', '=', 'l.ContactId')->where('c.IsActief', 1);
            })
            ->select('l.Id', 'l.Naam', 'l.ContactPersoon', 'l.Mobiel', 'c.Stad', 'c.Straatnaam', 'c.Huisnummer')
            ->distinct()->orderBy('l.Naam')->orderBy('l.Id')->limit($limiet)->offset($offset)->get()->all();
    }

    private function productenQuery(?int $allergeenId): Builder
    {
        return DB::table('ProductPerAllergeen as pa')
            ->join('Product as p', 'p.Id', '=', 'pa.ProductId')
            ->join('Allergeen as a', 'a.Id', '=', 'pa.AllergeenId')
            ->where('pa.IsActief', 1)->where('p.IsActief', 1)->where('a.IsActief', 1)
            ->when($allergeenId !== null, fn (Builder $query) => $query->where('a.Id', $allergeenId));
    }

    private function leveranciersQuery(int $productId): Builder
    {
        return DB::table('Leverancier as l')
            ->join('ProductPerLeverancier as pl', 'pl.LeverancierId', '=', 'l.Id')
            ->where('pl.ProductId', $productId)->where('pl.IsActief', 1)->where('l.IsActief', 1);
    }

    private function gebruiktMysql(): bool
    {
        return DB::connection()->getDriverName() === 'mysql';
    }

    /**
     * @param  array<int, int|null>  $parameters
     * @return array<int, stdClass>
     */
    private function procedure(string $naam, array $parameters): array
    {
        $placeholders = implode(', ', array_fill(0, count($parameters), '?'));
        $statement = DB::connection()->getPdo()->prepare("CALL {$naam}({$placeholders})");
        foreach ($parameters as $index => $waarde) {
            $statement->bindValue($index + 1, $waarde, $waarde === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        }
        $statement->execute();
        $resultaat = $statement->fetchAll(PDO::FETCH_OBJ);
        while ($statement->nextRowset()) {
        }
        $statement->closeCursor();

        return $resultaat;
    }
}
