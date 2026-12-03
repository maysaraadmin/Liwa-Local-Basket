@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold">{{ __('messages.catalog') }}</h1>

<form method="GET" action="{{ route('catalog') }}" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end">
    <div class="flex-1">
        <label for="q" class="block text-sm font-medium">{{ __('messages.search') }}</label>
        <input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="{{ __('messages.search_placeholder') }}"
               class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 dark:border-stone-700 dark:bg-stone-900">
    </div>
    <div class="flex-1">
        <label for="producer" class="block text-sm font-medium">{{ __('messages.producer') }}</label>
        <select id="producer" name="producer"
                class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 dark:border-stone-700 dark:bg-stone-900">
            <option value="">{{ __('messages.all') }}</option>
            @foreach ($producers as $producer)
                <option value="{{ $producer->id }}" @selected(request('producer') == $producer->id)>{{ $producer->name_en }}</option>
            @endforeach
        </select>
    </div>
    <div class="flex-1">
        <label for="category" class="block text-sm font-medium">{{ __('messages.category') }}</label>
        <select id="category" name="category"
                class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 dark:border-stone-700 dark:bg-stone-900">
            <option value="">{{ __('messages.all') }}</option>
            @foreach ($categories as $category)
                <option value="{{ $category->slug }}" @selected(request('category') == $category->slug)>{{ $category->name_en }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2 font-medium text-white hover:bg-emerald-700">
        {{ __('messages.filter') }}
    </button>
</form>

@if ($products->isEmpty())
    <p class="mt-10 text-stone-500">{{ __('messages.no_products') }}</p>
@else
    @foreach ($products->groupBy('producer_id') as $producerProducts)
        @php $producer = $producerProducts->first()->producer; @endphp
        <section class="mt-10">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold">{{ $producer->name_en }}</h2>
                <a href="{{ route('catalog.producer', $producer) }}" class="text-sm text-emerald-700 hover:underline dark:text-emerald-400">
                    {{ __('messages.view') }}
                </a>
            </div>
            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($producerProducts as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </section>
    @endforeach
@endif
@endsection