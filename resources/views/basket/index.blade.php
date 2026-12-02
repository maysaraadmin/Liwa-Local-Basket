@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold">{{ __('messages.your_basket') }}</h1>

@if (session('error'))
    <p class="mt-4 rounded-lg bg-red-100 px-4 py-3 text-red-800 dark:bg-red-900 dark:text-red-200">{{ session('error') }}</p>
@endif

@if (empty($lines))
    <p class="mt-6 text-stone-500">{{ __('messages.empty_basket') }}</p>
    <a href="{{ route('catalog') }}" class="mt-4 inline-block text-emerald-700 hover:underline dark:text-emerald-400">
        {{ __('messages.browse_catalog') }}
    </a>
@else
    <ul class="mt-6 divide-y divide-stone-200 dark:divide-stone-800">
        @foreach ($lines as $line)
            <li class="flex flex-col gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="font-medium">{{ $line['product']->name_en }}</p>
                    <p class="text-sm text-stone-500">AED {{ number_format((float) $line['product']->price_aed, 2) }} · {{ $line['product']->unit }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <form method="POST" action="{{ route('basket.update', $line['product']->id) }}" class="flex items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <label for="qty-{{ $line['product']->id }}" class="sr-only">{{ __('messages.quantity') }}</label>
                        <input id="qty-{{ $line['product']->id }}" type="number" min="0" name="quantity" value="{{ $line['quantity'] }}"
                               class="w-20 rounded-lg border border-stone-300 bg-white px-2 py-1 dark:border-stone-700 dark:bg-stone-900">
                        <button type="submit" class="rounded-lg bg-stone-200 px-3 py-1 text-sm dark:bg-stone-800">{{ __('messages.update') }}</button>
                    </form>
                    <form method="POST" action="{{ route('basket.remove', $line['product']->id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm text-red-600 hover:underline dark:text-red-400">{{ __('messages.remove') }}</button>
                    </form>
                    <span class="w-24 text-right font-semibold">AED {{ number_format((float) $line['line_total'], 2) }}</span>
                </div>
            </li>
        @endforeach
    </ul>

    <div class="mt-6 flex items-center justify-between border-t border-stone-200 pt-4 dark:border-stone-800">
        <span class="text-lg font-semibold">{{ __('messages.total') }}</span>
        <span class="text-lg font-bold">AED {{ number_format((float) $total, 2) }}</span>
    </div>

    <a href="{{ route('checkout') }}"
       class="mt-6 inline-block rounded-lg bg-emerald-600 px-6 py-3 font-medium text-white hover:bg-emerald-700">
        {{ __('messages.continue') }}
    </a>
@endif
@endsection