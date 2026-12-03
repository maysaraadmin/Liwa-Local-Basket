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
        $featured = Product::query()
            ->available()
            ->with(['producer', 'category', 'variants'])
            ->orderByDesc('id')
            ->take(6)
            ->get();

        return view('home', [
            'featured' => $featured,
            'categories' => Category::orderBy('sort_order')->get(),
            'producers' => Producer::active()->orderBy('name_en')->take(6)->get(),
        ]);
    }

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'producer' => ['nullable', 'integer'],
            'category' => ['nullable', 'string', 'max:255'],
            'q' => ['nullable', 'string', 'max:120'],
        ]);

        $search = $validated['q'] ?? null;

        $products = Product::query()
            ->available()
            ->with(['producer', 'category', 'variants'])
            ->when($validated['producer'] ?? null, fn ($query, $producerId) => $query->where('producer_id', $producerId))
            ->when($validated['category'] ?? null, fn ($query, $slug) => $query->whereHas('category', fn ($q) => $q->where('slug', $slug)))
            ->when($search, fn ($query, $term) => $query->where(function ($q) use ($term) {
                $q->where('name_en', 'like', '%'.$term.'%')
                    ->orWhere('name_ar', 'like', '%'.$term.'%');
            }))
            ->orderBy('name_en')
            ->paginate(12)
            ->withQueryString();

        $producers = Producer::active()->orderBy('name_en')->get();
        $categories = Category::orderBy('sort_order')->get();

        return view('catalog.index', [
            'products' => $products,
            'producers' => $producers,
            'categories' => $categories,
        ]);
    }

    public function category(string $slug): View
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $products = Product::query()
            ->available()
            ->where('category_id', $category->id)
            ->with(['producer', 'category', 'variants'])
            ->orderBy('name_en')
            ->paginate(12);

        return view('catalog.category', [
            'category' => $category,
            'products' => $products,
        ]);
    }

    public function producers(): View
    {
        return view('catalog.producers', [
            'producers' => Producer::active()->orderBy('name_en')->get(),
        ]);
    }

    public function producer(int $producer): View
    {
        $producer = Producer::active()->findOrFail($producer);

        $products = Product::query()
            ->available()
            ->where('producer_id', $producer->id)
            ->with(['category', 'variants'])
            ->orderBy('name_en')
            ->paginate(12);

        $related = Product::query()
            ->available()
            ->where('producer_id', '!=', $producer->id)
            ->with(['producer', 'category', 'variants'])
            ->orderBy('id')
            ->limit(3)
            ->get();

        return view('catalog.producer', [
            'producer' => $producer,
            'products' => $products,
            'related' => $related,
        ]);
    }
}
