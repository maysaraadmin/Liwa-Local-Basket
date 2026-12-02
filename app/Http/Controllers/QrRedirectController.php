<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class QrRedirectController extends Controller
{
    public function show(string $slug): RedirectResponse
    {
        if (preg_match('/^[A-Za-z0-9_-]+$/', $slug) === 1) {
            session(['source_qr_slug' => $slug]);
        }

        return redirect()->route('catalog');
    }
}
