@extends('layouts.app')

@section('content')
@php
    $stockColors = [
        'available' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900 dark:text-emerald-200',
        'limited' => 'bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200',
        'sold_out' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
    ];
@endphp

<h1 class="text-2xl font-bold">{{ $campaign->name }}</h1>
<p class="mt-2 text-stone-600 dark:text-stone-400">{{ str_replace('{link}', $link, $campaign->message_template) }}</p>

@if ($products->isEmpty())
    <p class="mt-6 text-stone-500">{{ __('messages.no_products') }}</p>
@else
    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($products as $product)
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
                                {{ __('messages.order_now') }}
                            </button>
                        </form>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
@endif

<div class="mt-10 border-t border-stone-200 pt-6 dark:border-stone-800">
    <form method="POST" action="{{ route('reorder.opt-out', $campaign->slug) }}" class="flex flex-col gap-2 sm:flex-row sm:items-end">
        @csrf
        <div class="flex-1">
            <label for="optout-phone" class="block text-sm font-medium">{{ __('messages.phone_number') }}</label>
            <input id="optout-phone" name="phone" type="tel" required
                   class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 dark:border-stone-700 dark:bg-stone-900">
        </div>
        <button type="submit" class="rounded-lg bg-stone-200 px-4 py-2 text-sm dark:bg-stone-800">
            {{ __('messages.opt_out') }}
        </button>
    </form>
</div>
@endsection