<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Lang;

class LocaleController extends Controller
{
    /**
     * Switch the current locale (no page refresh — the client picks up the
     * fresh dictionary from /locale/dictionary?lang=km).
     */
    public function switch(Request $request, string $lang): JsonResponse
    {
        if (! in_array($lang, SetLocale::SUPPORTED, true)) {
            return response()->json(['ok' => false, 'message' => 'unsupported locale'], 422);
        }

        $request->session()->put('locale', $lang);
        App::setLocale($lang);

        Cookie::queue(cookie('locale', $lang, 60 * 24 * 365));

        return response()->json([
            'ok' => true,
            'locale' => $lang,
            'dictionary' => $this->dictionaryFor($lang),
        ]);
    }

    public function dictionary(Request $request): JsonResponse
    {
        $lang = $request->query('lang', app()->getLocale());
        if (! in_array($lang, SetLocale::SUPPORTED, true)) {
            $lang = 'en';
        }

        return response()->json([
            'locale' => $lang,
            'dictionary' => $this->dictionaryFor($lang),
        ]);
    }

    private function dictionaryFor(string $lang): array
    {
        $flat = [];
        foreach (['admin'] as $namespace) {
            $items = Lang::get($namespace, [], $lang);
            if (is_array($items)) {
                foreach ($items as $key => $value) {
                    if (is_string($value)) {
                        $flat[$namespace.'.'.$key] = $value;
                    }
                }
            }
        }

        return $flat;
    }
}
