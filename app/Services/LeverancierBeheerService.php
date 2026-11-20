<?php

namespace App\Services;

use App\Exceptions\LeverancierUpdateFailed;
use App\Models\Leverancier;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use PDO;
use stdClass;

class LeverancierBeheerService
{
    public function paginate(): LengthAwarePaginator
    {
        $page = LengthAwarePaginator::resolveCurrentPage();

        if (DB::connection()->getDriverName() !== 'mysql') {
            $paginator = Leverancier::query()
                ->with('contact')
                ->orderBy('Naam')
                ->orderBy('Id')
                ->paginate(4);

            $paginator->setCollection($paginator->getCollection()->map(
                fn (Leverancier $leverancier): stdClass => $this->toSupplierRow($leverancier)
            ));

            return $paginator;
        }

        $statement = DB::connection()->getPdo()->prepare(
            'CALL sp_Be03_GetLeveranciersPaginering(?, ?)'
        );
        $statement->bindValue(1, 4, PDO::PARAM_INT);
        $statement->bindValue(2, ($page - 1) * 4, PDO::PARAM_INT);
        $statement->execute();

        $total = (int) $statement->fetchColumn();
        $statement->nextRowset();
        $leveranciers = $statement->fetchAll(PDO::FETCH_OBJ);

        while ($statement->nextRowset()) {
        }

        $statement->closeCursor();

        return new LengthAwarePaginator(
            $leveranciers,
            $total,
            4,
            $page,
            [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
                'query' => request()->query(),
            ],
        );
    }

    public function find(int $leverancierId): ?stdClass
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            $leverancier = Leverancier::query()
                ->with('contact')
                ->find($leverancierId);

            return $leverancier ? $this->toSupplierRow($leverancier) : null;
        }

        $statement = DB::connection()->getPdo()->prepare(
            'CALL sp_Be03_GetLeverancierDetails(?)'
        );
        $statement->bindValue(1, $leverancierId, PDO::PARAM_INT);
        $statement->execute();
        $leverancier = $statement->fetch(PDO::FETCH_OBJ);

        while ($statement->nextRowset()) {
        }

        $statement->closeCursor();

        return $leverancier ?: null;
    }

    /**
     * @param array{
     *     Naam: string,
     *     ContactPersoon: string,
     *     LeverancierNummer: string,
     *     Mobiel: string,
     *     Straatnaam: ?string,
     *     Huisnummer: ?string,
     *     Postcode: ?string,
     *     Stad: ?string
     * } $gegevens
     */
    public function update(int $leverancierId, array $gegevens): void
    {
        DB::transaction(function () use ($leverancierId, $gegevens): void {
            $simulateFailure = $this->shouldSimulateFailure($leverancierId);

            if (DB::connection()->getDriverName() === 'mysql' && ! $simulateFailure) {
                $this->updateWithStoredProcedure($leverancierId, $gegevens);

                return;
            }

            $leverancier = Leverancier::query()
                ->lockForUpdate()
                ->with('contact')
                ->findOrFail($leverancierId);

            if ($leverancier->contact === null) {
                throw new LeverancierUpdateFailed('De leverancier heeft geen gekoppeld contactrecord.');
            }

            DB::table('Contact')
                ->where('Id', $leverancier->ContactId)
                ->update([
                    'ContactPersoon' => $gegevens['ContactPersoon'],
                    'Straatnaam' => $gegevens['Straatnaam'],
                    'Huisnummer' => $gegevens['Huisnummer'],
                    'Postcode' => $gegevens['Postcode'],
                    'Stad' => $gegevens['Stad'],
                    'DatumGewijzigd' => now(),
                ]);

            if ($simulateFailure) {
                throw new LeverancierUpdateFailed('De teststoring is gecontroleerd geactiveerd.');
            }

            DB::table('Leverancier')
                ->where('Id', $leverancierId)
                ->update([
                    'Naam' => $gegevens['Naam'],
                    'ContactPersoon' => $gegevens['ContactPersoon'],
                    'LeverancierNummer' => $gegevens['LeverancierNummer'],
                    'Mobiel' => $gegevens['Mobiel'],
                    'DatumGewijzigd' => now(),
                ]);
        });
    }

    private function shouldSimulateFailure(int $leverancierId): bool
    {
        return app()->environment('testing')
            && (bool) config('leverancier.simulate_update_failure')
            && DB::table('Leverancier')
                ->where('Id', $leverancierId)
                ->value('Naam') === 'De Bron';
    }

    /**
     * @param array{
     *     Naam: string,
     *     ContactPersoon: string,
     *     LeverancierNummer: string,
     *     Mobiel: string,
     *     Straatnaam: ?string,
     *     Huisnummer: ?string,
     *     Postcode: ?string,
     *     Stad: ?string
     * } $gegevens
     */
    private function updateWithStoredProcedure(int $leverancierId, array $gegevens): void
    {
        $pdo = DB::connection()->getPdo();
        $statement = $pdo->prepare(
            'CALL sp_Be03_UpdateLeverancier(?, ?, ?, ?, ?, ?, ?, ?, ?, @p_result)'
        );
        $statement->bindValue(1, $leverancierId, PDO::PARAM_INT);

        foreach ([
            'Naam',
            'ContactPersoon',
            'LeverancierNummer',
            'Mobiel',
            'Straatnaam',
            'Huisnummer',
            'Postcode',
            'Stad',
        ] as $index => $key) {
            $value = $gegevens[$key];
            $statement->bindValue(
                $index + 2,
                $value,
                $value === null ? PDO::PARAM_NULL : PDO::PARAM_STR,
            );
        }

        $statement->execute();

        while ($statement->nextRowset()) {
        }

        $statement->closeCursor();
        $result = (int) $pdo->query('SELECT @p_result')->fetchColumn();

        if ($result !== 1) {
            throw new LeverancierUpdateFailed('De Stored Procedure heeft de wijziging niet bevestigd.');
        }
    }

    private function toSupplierRow(Leverancier $leverancier): stdClass
    {
        $contact = $leverancier->contact;

        return (object) [
            'Id' => $leverancier->Id,
            'Naam' => $leverancier->Naam,
            'ContactPersoon' => $contact?->ContactPersoon ?? $leverancier->ContactPersoon,
            'LeverancierNummer' => $leverancier->LeverancierNummer,
            'Mobiel' => $leverancier->Mobiel,
            'Straatnaam' => $contact?->Straatnaam,
            'Huisnummer' => $contact?->Huisnummer,
            'Postcode' => $contact?->Postcode,
            'Stad' => $contact?->Stad,
        ];
    }
}
