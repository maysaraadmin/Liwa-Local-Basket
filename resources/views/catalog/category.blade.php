@extends('layouts.app')

@section('content')
<nav class="breadcrumb">
    <a href="{{ route('catalog') }}" class="hover:text-emerald-700 dark:hover:text-emerald-400">{{ __('messages.catalog') }}</a>
    <span>/</span>
    <span class="text-stone-700 dark:text-stone-300">{{ $category->name_en }}</span>
</nav>

<div class="mt-2 flex items-end justify-between">
    <div>
        <h1 class="text-2xl font-bold tracking-tight">{{ $category->name_en }}</h1>
        <p class="text-stone-500">{{ $category->name_ar }}</p>
    </div>
    <span class="text-sm text-stone-500">{{ $products->total() }} {{ __('messages.products') }}</span>
</div>

@if ($products->isEmpty())
    <div class="card mt-10 p-10 text-center text-stone-500">{{ __('messages.no_products') }}</div>
@else
    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($products as $product)
            @include('partials.product-card', ['product' => $product])
        @endforeach
    </div>

    <div class="mt-8">{{ $products->links() }}</div>
@endif
@endsection