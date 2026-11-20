<?php

namespace App\Http\Controllers;

use App\Exceptions\LeverancierUpdateFailed;
use App\Http\Requests\UpdateLeverancierRequest;
use App\Services\LeverancierBeheerService;
use Illuminate\Database\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use PDOException;

class WijzigLeverancierController extends Controller
{
    public function index(LeverancierBeheerService $service): View
    {
        return view('leverancier.beheer.index', [
            'leveranciers' => $service->paginate(),
        ]);
    }

    public function show(int $leverancierId, LeverancierBeheerService $service): View
    {
        $leverancier = $service->find($leverancierId);

        abort_if($leverancier === null, 404, 'Leverancier niet gevonden.');

        return view('leverancier.beheer.show', [
            'leverancier' => $leverancier,
        ]);
    }

    public function edit(int $leverancierId, LeverancierBeheerService $service): View
    {
        $leverancier = $service->find($leverancierId);

        abort_if($leverancier === null, 404, 'Leverancier niet gevonden.');

        return view('leverancier.beheer.edit', [
            'leverancier' => $leverancier,
        ]);
    }

    public function update(
        UpdateLeverancierRequest $request,
        int $leverancierId,
        LeverancierBeheerService $service,
    ): RedirectResponse {
        try {
            $service->update($leverancierId, $request->validated());
            $melding = 'De wijzigingen zijn doorgevoerd';
        } catch (LeverancierUpdateFailed|ConnectionException|PDOException $exception) {
            Log::error('Leverancierswijziging mislukt.', [
                'leverancier_id' => $leverancierId,
                'exception' => $exception,
            ]);

            $melding = 'Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens';
        }

        return redirect()
            ->route('leverancier.wijzigen.melding', $leverancierId)
            ->with('leverancier_melding', $melding);
    }

    public function melding(int $leverancierId): View|RedirectResponse
    {
        $melding = session('leverancier_melding');

        if (! is_string($melding)) {
            return redirect()->route('leverancier.wijzigen.show', $leverancierId);
        }

        return view('leverancier.beheer.melding', [
            'melding' => $melding,
            'redirectUrl' => route('leverancier.wijzigen.show', $leverancierId),
        ]);
    }
}
