<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class FirstLetterController extends Controller
{
    // Az API-nak nincs kezdőbetű-végpontja, ezért a betűk listáját mi adjuk meg.
    // A nevek lekérdezése a /names végpont firstLetter paraméterével történik.
    private const LETTERS = [
        'A', 'Á', 'B', 'C', 'D', 'E', 'É', 'F', 'G', 'H', 'I', 'Í', 'J', 'K', 'L',
        'M', 'N', 'O', 'Ó', 'Ö', 'Ő', 'P', 'R', 'S', 'T', 'U', 'Ú', 'Ü', 'Ű', 'V', 'Z',
    ];

    public function index()
    {
        return view('firstletters.index', [
            'letters' => self::LETTERS,
        ]);
    }

    public function show(Request $request, $letter)
    {
        $letter = mb_strtoupper($letter);

        if (!in_array($letter, self::LETTERS, true)) {
            return redirect()
                ->route('firstletters.index')
                ->with('error', 'Ilyen kezdőbetű nincs a listában.');
        }

        $query = array_filter([
            'firstLetter' => $letter,
            'pageToken' => $request->get('pageToken'),
            'fields' => 'sex',
            'limit' => 20,
        ], fn ($value) => $value !== null && $value !== '');

        $response = Http::api()->get('/names', $query);

        if ($response->failed()) {
            session()->now('error', 'Hiba történt az adatok lekérdezése során.');

            return view('firstletters.show', [
                'letter' => $letter,
                'entities' => [],
                'nextPageToken' => null,
            ]);
        }

        $body = json_decode($response->body(), false);

        return view('firstletters.show', [
            'letter' => $letter,
            'entities' => $body->data ?? [],
            'nextPageToken' => $body->nextPageToken ?? null,
        ]);
    }
}
