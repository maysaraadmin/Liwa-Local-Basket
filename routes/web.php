<?php

use App\Http\Controllers\CatalogController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogController::class, 'home'])->name('home');
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog');
Route::get('/catalog/{producer}', [CatalogController::class, 'producer'])->name('catalog.producer');

Route::get('/locale/{code}', function (string $code) {
    if (in_array($code, ['en', 'ar'], true)) {
        session(['locale' => $code]);
    }

    return back();
})->name('locale');
