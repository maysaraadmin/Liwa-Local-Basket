@extends('layouts.app')

@section('content')
@php
    $stockColors = [
        'available' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900 dark:text-emerald-200',
        'limited' => 'bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200',
        'sold_out' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
    ];
@endphp

<h1 class="text-2xl font-bold">{{ __('messages.catalog') }}</h1>

<form method="GET" action="{{ route('catalog') }}" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end">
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
                    <article class="flex flex-col overflow-hidden rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                        <div class="flex aspect-[4/3] items-center justify-center bg-stone-100 text-stone-400 dark:bg-stone-800">
                            @if ($product->image_path)
                                <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name_en }}" class="h-full w-full object-cover">
                            @else
                                <span class="text-sm">{{ __('messages.product') }}</span>
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col p-4">
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="font-semibold">{{ $product->name_en }}</h3>
                                <span class="whitespace-nowrap rounded-full px-2 py-0.5 text-xs font-medium {{ $stockColors[$product->stock_status] ?? '' }}">
                                    {{ __('messages.'.$product->stock_status) }}
                                </span>
                            </div>
                            <p class="mt-1 text-sm text-stone-500">{{ $product->unit }}</p>
                            <div class="mt-auto flex items-center justify-between pt-3">
                                <span class="font-semibold">AED {{ number_format((float) $product->price_aed, 2) }}</span>
                                <form method="POST" action="{{ route('basket.add') }}">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" @disabled($product->isSoldOut())
                                            class="rounded-lg bg-emerald-600 px-3 py-1 text-sm font-medium text-white hover:bg-emerald-700 disabled:cursor-not-allowed disabled:bg-stone-300 disabled:text-stone-500">
                                        {{ __('messages.add_to_basket') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endforeach
@endif
@endsection