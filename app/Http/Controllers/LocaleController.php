<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class LocaleController extends Controller
{
    public function __invoke(string $code): RedirectResponse
    {
        if (in_array($code, ['en', 'ar'], true)) {
            session(['locale' => $code]);
        }

        return back();
    }
}
