<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class NameController extends Controller
{
    public function index(Request $request)
    {
        $query = array_filter([
            'search' => $request->get('search'),
            'sex' => $request->get('sex'),
            'pageToken' => $request->get('pageToken'),
            'fields' => 'sex',
            'limit' => 20,
        ], fn ($value) => $value !== null && $value !== '');

        $response = Http::api()->get('/names', $query);

        if ($response->failed()) {
            // Nem irányítunk át ugyanerre az oldalra, mert végtelen átirányítás lenne.
            session()->now('error', $this->errorMessage($response));

            return view('names.index', [
                'entities' => [],
                'nextPageToken' => null,
            ]);
        }

        return view('names.index', [
            'entities' => $this->getNames($response),
            'nextPageToken' => $this->getNextPageToken($response),
        ]);
    }

    public function show($name)
    {
        $response = Http::api()->get('/names/' . rawurlencode($name), ['fields' => '*']);

        if ($response->failed()) {
            return redirect()
                ->route('names.index')
                ->with('error', $response->status() === 404
                    ? 'A név nem található.'
                    : $this->errorMessage($response));
        }

        // A névnapok külön végponton vannak, és nem létfontosságúak az oldalhoz.
        $namedayResponse = Http::api()->get('/namedays/' . rawurlencode($name));

        return view('names.show', [
            'entity' => $this->getName($response),
            'namedays' => $namedayResponse->failed() ? [] : $this->getNamedays($namedayResponse),
        ]);
    }

    private function getNames($response)
    {
        $body = json_decode($response->body(), false);
        return $body->data ?? [];
    }

    private function getNextPageToken($response)
    {
        $body = json_decode($response->body(), false);
        return $body->nextPageToken ?? null;
    }

    private function getName($response)
    {
        return json_decode($response->body(), false);
    }

    private function getNamedays($response)
    {
        $body = json_decode($response->body(), false);
        return $body->dates ?? [];
    }

    private function errorMessage($response)
    {
        return match ($response->status()) {
            401, 403 => 'Az API elutasította a kérést. Ellenőrizd az ügyfél-azonosítót, az API-kulcsot és az engedélyezett domaint.',
            429 => 'Túl sok kérés ment az API-nak. Várj egy percet, aztán próbáld újra.',
            default => 'Hiba történt az adatok lekérdezése során.',
        };
    }
}
