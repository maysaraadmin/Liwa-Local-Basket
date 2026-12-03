@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold tracking-tight">{{ __('messages.wishlist') }}</h1>

@if ($products->isEmpty())
    <div class="card mt-6 p-10 text-center">
        <p class="text-stone-500">{{ __('messages.empty_wishlist') }}</p>
        <a href="{{ route('catalog') }}" class="btn-primary mt-4">{{ __('messages.browse_catalog') }}</a>
    </div>
@else
    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($products as $product)
            @include('partials.product-card', ['product' => $product])
        @endforeach
    </div>
@endif
@endsection