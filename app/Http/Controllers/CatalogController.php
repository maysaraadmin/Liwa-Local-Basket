<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Producer;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function home(): View
    {
        return view('home');
    }

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'producer' => ['nullable', 'integer'],
            'category' => ['nullable', 'string', 'max:255'],
        ]);

        $products = Product::query()
            ->active()
            ->whereHas('producer', fn ($query) => $query->where('is_active', true))
            ->with(['producer', 'category'])
            ->when($validated['producer'] ?? null, fn ($query, $producerId) => $query->where('producer_id', $producerId))
            ->when($validated['category'] ?? null, fn ($query, $slug) => $query->whereHas('category', fn ($q) => $q->where('slug', $slug)))
            ->orderBy('name_en')
            ->get();

        return view('catalog.index', [
            'products' => $products,
            'producers' => Producer::active()->orderBy('name_en')->get(),
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function producer(int $producer): View
    {
        $producer = Producer::active()->findOrFail($producer);

        $products = Product::query()
            ->active()
            ->where('producer_id', $producer->id)
            ->with('category')
            ->orderBy('name_en')
            ->get();

        return view('catalog.producer', [
            'producer' => $producer,
            'products' => $products,
        ]);
    }
}
