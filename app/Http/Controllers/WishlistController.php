<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(): View
    {
        $ids = session('wishlist', []);

        $products = Product::query()
            ->available()
            ->whereIn('id', $ids)
            ->with(['producer', 'category', 'variants'])
            ->orderBy('name_en')
            ->get();

        return view('wishlist.index', ['products' => $products]);
    }

    public function toggle(Request $request, int $product): RedirectResponse
    {
        $product = Product::available()
            ->findOrFail($product);

        $wishlist = session('wishlist', []);

        if (in_array($product->id, $wishlist, true)) {
            $wishlist = array_values(array_filter($wishlist, fn ($id) => $id !== $product->id));
        } else {
            $wishlist[] = $product->id;
        }

        session(['wishlist' => $wishlist]);

        return back();
    }
}
