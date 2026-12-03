@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold tracking-tight">{{ __('messages.your_basket') }}</h1>

@if (empty($lines))
    <div class="card mt-6 p-10 text-center">
        <p class="text-stone-500">{{ __('messages.empty_basket') }}</p>
        <a href="{{ route('catalog') }}" class="btn-primary mt-4">{{ __('messages.browse_catalog') }}</a>
    </div>
@else
    <ul class="card mt-6 divide-y divide-stone-200 dark:divide-stone-800">
        @foreach ($lines as $line)
            <li class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="font-medium">{{ $line['product']->name_en }}</p>
                    <p class="text-sm text-stone-500">
                        @if ($line['variant'])
                            {{ $line['variant']->displayName() }} ·
                        @endif
                        AED {{ number_format((float) $line['unit_price'], 2) }} · {{ $line['product']->unit }}
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <form method="POST" action="{{ route('basket.update', $line['key']) }}" class="flex items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <label for="qty-{{ $line['key'] }}" class="sr-only">{{ __('messages.quantity') }}</label>
                        <input id="qty-{{ $line['key'] }}" type="number" min="0" name="quantity" value="{{ $line['quantity'] }}" class="input w-20">
                        <button type="submit" class="btn-secondary">{{ __('messages.update') }}</button>
                    </form>
                    <form method="POST" action="{{ route('basket.remove', $line['key']) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm text-red-600 hover:underline dark:text-red-400">{{ __('messages.remove') }}</button>
                    </form>
                    <span class="w-24 text-right font-semibold">AED {{ number_format((float) $line['line_total'], 2) }}</span>
                </div>
            </li>
        @endforeach
    </ul>

    <div class="card mt-6 p-4">
        @if ($discountCode)
            <p class="text-sm">{{ __('messages.discount_applied') }} <span class="font-semibold">{{ $discountCode }}</span></p>
            <form method="POST" action="{{ route('basket.discount.remove') }}" class="mt-2">
                @csrf
                <button type="submit" class="text-sm text-red-600 hover:underline dark:text-red-400">{{ __('messages.remove') }}</button>
            </form>
        @else
            <form method="POST" action="{{ route('basket.discount') }}" class="flex flex-col gap-2 sm:flex-row sm:items-end">
                @csrf
                <div class="flex-1">
                    <label for="code" class="label">{{ __('messages.discount_code') }}</label>
                    <input id="code" name="code" type="text" value="{{ old('code') }}" class="input mt-1 uppercase">
                </div>
                <button type="submit" class="btn-secondary">{{ __('messages.apply') }}</button>
            </form>
        @endif
    </div>

    <div class="card mt-6 space-y-2 p-5">
        <div class="flex items-center justify-between">
            <span>{{ __('messages.subtotal') }}</span>
            <span>AED {{ number_format((float) $subtotal, 2) }}</span>
        </div>
        @if ($discount > 0)
            <div class="flex items-center justify-between text-emerald-700 dark:text-emerald-400">
                <span>{{ __('messages.discount') }}</span>
                <span>− AED {{ number_format((float) $discount, 2) }}</span>
            </div>
        @endif
        <div class="flex items-center justify-between border-t border-stone-200 pt-2 text-lg font-bold dark:border-stone-800">
            <span>{{ __('messages.total') }}</span>
            <span>AED {{ number_format((float) $total, 2) }}</span>
        </div>
    </div>

    <a href="{{ route('checkout') }}" class="btn-primary mt-6 px-6 py-3">{{ __('messages.continue') }}</a>
@endif
@endsection