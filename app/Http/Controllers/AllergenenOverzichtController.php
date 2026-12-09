<?php

namespace App\Http\Controllers;

use App\Models\AllergenenOverzicht;
use App\Services\Paginering;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use PDOException;

class AllergenenOverzichtController extends Controller
{
    private const PER_PAGINA = 4;

    public function __construct(private AllergenenOverzicht $overzicht, private Paginering $paginering) {}

    public function index(Request $request): View
    {
        $allergeenId = $this->nummer($request->query('allergeen'), true, 'Ongeldig allergeen.');
        $pagina = $this->nummer($request->query('page', '1'), false, 'Ongeldig paginanummer.');

        try {
            $allergenen = $this->overzicht->allergenen();
            $this->controleerAllergeen($allergenen, $allergeenId);
            $aantal = $this->overzicht->aantalProducten($allergeenId);
            $this->controleerPagina($pagina, $aantal);
            $producten = $this->overzicht->producten($allergeenId, self::PER_PAGINA, $this->paginering->offset($pagina, self::PER_PAGINA));

            return view('allergeen.overzicht', [
                'allergenen' => $allergenen,
                'allergeenId' => $allergeenId,
                'producten' => $this->paginator($request, $producten, $aantal, $pagina),
            ]);
        } catch (QueryException|PDOException $exception) {
            $this->databaseFout($exception);
        }
    }

    public function leveranciers(Request $request, string $productId): View
    {
        $productId = $this->nummer($productId, false, 'Ongeldig product.');
        $allergeenId = $this->nummer($request->query('allergeen'), true, 'Ongeldig allergeen.');
        $overzichtPagina = $this->nummer($request->query('overzicht_page', '1'), false, 'Ongeldig paginanummer.');
        $pagina = $this->nummer($request->query('page', '1'), false, 'Ongeldig paginanummer.');

        try {
            $this->controleerAllergeen($this->overzicht->allergenen(), $allergeenId);
            $product = $this->overzicht->product($productId);
            if ($product === null) {
                abort(response('Product niet gevonden.', 404));
            }
            $aantal = $this->overzicht->aantalLeveranciers($productId);
            $this->controleerPagina($pagina, $aantal);
            $leveranciers = $this->overzicht->leveranciers($productId, self::PER_PAGINA, $this->paginering->offset($pagina, self::PER_PAGINA));

            return view('allergeen.leveranciers', [
                'product' => $product,
                'leveranciers' => $this->paginator($request, $leveranciers, $aantal, $pagina),
                'terug' => route('allergenen.index', ['allergeen' => $allergeenId, 'page' => $overzichtPagina]),
            ]);
        } catch (QueryException|PDOException $exception) {
            $this->databaseFout($exception);
        }
    }

    private function nummer(mixed $waarde, bool $optioneel, string $melding): ?int
    {
        if ($optioneel && ($waarde === null || $waarde === '')) {
            return null;
        }

        abort_unless(is_string($waarde) && preg_match('/^[1-9][0-9]{0,8}$/D', $waarde), 422, $melding);

        return (int) $waarde;
    }

    /** @param array<int, \stdClass> $allergenen */
    private function controleerAllergeen(array $allergenen, ?int $id): void
    {
        if ($id !== null) {
            abort_unless(collect($allergenen)->contains(fn ($allergeen) => (int) $allergeen->Id === $id), 422, 'Ongeldig allergeen.');
        }
    }

    private function controleerPagina(int $pagina, int $aantal): void
    {
        if ($pagina > max(1, $this->paginering->aantalPaginas($aantal, self::PER_PAGINA))) {
            abort(response('Deze pagina bestaat niet.', 404));
        }
    }

    /** @param array<int, \stdClass> $records */
    private function paginator(Request $request, array $records, int $aantal, int $pagina): LengthAwarePaginator
    {
        return new LengthAwarePaginator($records, $aantal, self::PER_PAGINA, $pagina, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);
    }

    private function databaseFout(QueryException|PDOException $exception): never
    {
        Log::error('Ophalen van allergenen of leveranciers mislukt.', ['exception' => $exception]);

        abort(response('De database is tijdelijk niet beschikbaar. Probeer het later opnieuw.', 503));
    }
}
