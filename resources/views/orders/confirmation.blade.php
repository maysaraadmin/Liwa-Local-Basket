@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-xl">
    <div class="card p-8 text-center">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 text-2xl text-emerald-700 dark:bg-emerald-900 dark:text-emerald-200">✓</div>
        <h1 class="mt-4 text-2xl font-bold text-emerald-700 dark:text-emerald-400">{{ __('messages.confirmation') }}</h1>
        <p class="mt-1 text-sm text-stone-500">{{ __('messages.save_reference') }}</p>
        <p class="mt-3 text-3xl font-bold tracking-tight">{{ $order->reference }}</p>
    </div>

    <div class="card mt-6 p-6">
        <ul class="divide-y divide-stone-200 dark:divide-stone-800">
            @foreach ($order->items as $item)
                <li class="flex justify-between py-2 text-sm">
                    <span>
                        {{ $item->product->name_en ?? 'Item' }}
                        @if ($item->variant) ({{ $item->variant->displayName() }}) @endif
                        × {{ $item->quantity }}
                    </span>
                    <span>AED {{ number_format((float) $item->line_total_aed, 2) }}</span>
                </li>
            @endforeach
        </ul>

        <div class="mt-4 space-y-2 border-t border-stone-200 pt-4 dark:border-stone-800">
            @if ((float) $order->discount_aed > 0)
                <div class="flex justify-between text-sm text-emerald-700 dark:text-emerald-400">
                    <span>{{ __('messages.discount') }} {{ $order->discount_code ? '('.$order->discount_code.')' : '' }}</span>
                    <span>− AED {{ number_format((float) $order->discount_aed, 2) }}</span>
                </div>
            @endif
            <div class="flex justify-between font-semibold">
                <span>{{ __('messages.total') }}</span>
                <span>AED {{ number_format((float) $order->total_aed, 2) }}</span>
            </div>
        </div>

        <div class="mt-4 flex justify-between text-sm">
            <span class="text-stone-500">{{ __('messages.payment_status') }}</span>
            <span>{{ __('messages.payment_'.$order->payment_status) }}</span>
        </div>

        <div class="mt-6 rounded-xl bg-stone-100 p-4 text-sm dark:bg-stone-800/60">
            <p class="font-medium">{{ __('messages.pickup_slot') }}</p>
            <p>{{ $order->slot->location->name_en ?? '' }}</p>
            <p>{{ \Illuminate\Support\Carbon::parse($order->slot->date)->toDateString() }} · {{ substr($order->slot->start_time, 0, 5) }}–{{ substr($order->slot->end_time, 0, 5) }}</p>
            <p class="text-stone-500">{{ $order->slot->location->address ?? '' }}</p>
        </div>

        <a href="{{ route('catalog') }}" class="btn-primary mt-6 w-full">{{ __('messages.continue') }}</a>
    </div>
</div>
@endsection