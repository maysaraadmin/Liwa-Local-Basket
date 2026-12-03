@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold">{{ __('messages.wishlist') }}</h1>

@if ($products->isEmpty())
    <p class="mt-6 text-stone-500">{{ __('messages.empty_wishlist') }}</p>
    <a href="{{ route('catalog') }}" class="mt-4 inline-block text-emerald-700 hover:underline dark:text-emerald-400">
        {{ __('messages.browse_catalog') }}
    </a>
@else
    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($products as $product)
            @include('partials.product-card', ['product' => $product])
        @endforeach
    </div>
@endif
@endsection