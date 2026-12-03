@extends('layouts.app')

@section('content')
<div class="flex flex-col gap-2">
    <h1 class="text-2xl font-bold tracking-tight">{{ __('messages.catalog') }}</h1>
    <p class="text-sm text-stone-500">{{ __('messages.catalog_subtitle') }}</p>
</div>

<form method="GET" action="{{ route('catalog') }}" class="card mt-4 flex flex-col gap-3 p-4 sm:flex-row sm:items-end">
    <div class="flex-1">
        <label for="q" class="label">{{ __('messages.search') }}</label>
        <input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="{{ __('messages.search_placeholder') }}" class="input mt-1">
    </div>
    <div class="flex-1">
        <label for="producer" class="label">{{ __('messages.producer') }}</label>
        <select id="producer" name="producer" class="input mt-1">
            <option value="">{{ __('messages.all') }}</option>
            @foreach ($producers as $producer)
                <option value="{{ $producer->id }}" @selected(request('producer') == $producer->id)>{{ $producer->name_en }}</option>
            @endforeach
        </select>
    </div>
    <div class="flex-1">
        <label for="category" class="label">{{ __('messages.category') }}</label>
        <select id="category" name="category" class="input mt-1">
            <option value="">{{ __('messages.all') }}</option>
            @foreach ($categories as $category)
                <option value="{{ $category->slug }}" @selected(request('category') == $category->slug)>{{ $category->name_en }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn-primary">{{ __('messages.filter') }}</button>
</form>

@if ($products->isEmpty())
    <div class="card mt-10 p-10 text-center text-stone-500">{{ __('messages.no_products') }}</div>
@else
    @foreach ($products->getCollection()->groupBy('producer_id') as $producerProducts)
        @php $producer = $producerProducts->first()->producer; @endphp
        <section class="mt-10">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold">{{ $producer->name_en }}</h2>
                <a href="{{ route('catalog.producer', $producer) }}" class="btn-ghost px-2 py-1 text-sm">{{ __('messages.view') }}</a>
            </div>
            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($producerProducts as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </section>
    @endforeach

    <div class="mt-8">{{ $products->links() }}</div>
@endif
@endsection