@extends('layouts.app')

@section('content')
<nav class="text-sm text-stone-500">
    <a href="{{ route('catalog') }}" class="hover:underline">{{ __('messages.catalog') }}</a>
</nav>

<h1 class="mt-2 text-2xl font-bold">{{ $producer->name_en }}</h1>
<p class="text-stone-500">{{ $producer->name_ar }}</p>

@if ($products->isEmpty())
    <p class="mt-10 text-stone-500">{{ __('messages.no_products') }}</p>
@else
    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($products as $product)
            @include('partials.product-card', ['product' => $product])
        @endforeach
    </div>
@endif

@if ($related->isNotEmpty())
    <section class="mt-12">
        <h2 class="text-xl font-semibold">{{ __('messages.related_products') }}</h2>
        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($related as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </section>
@endif
@endsection