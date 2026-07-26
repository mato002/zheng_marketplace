<?php

namespace App\Http\Controllers;

use App\Support\LocaleManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function switch(Request $request, string $locale): RedirectResponse
    {
        if (! LocaleManager::isSupported($locale)) {
            abort(404);
        }

        $request->session()->put('locale', $locale);

        cookie()->queue('locale', $locale, 60 * 24 * 365);

        return redirect()->back(fallback: route('home'));
    }
}
