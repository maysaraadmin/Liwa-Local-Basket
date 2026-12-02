@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-xl">
    <h1 class="text-2xl font-bold text-emerald-700 dark:text-emerald-400">{{ __('messages.confirmation') }}</h1>

    <div class="mt-6 rounded-xl border border-stone-200 bg-white p-6 dark:border-stone-800 dark:bg-stone-900">
        <p class="text-sm text-stone-500">{{ __('messages.order_reference') }}</p>
        <p class="text-2xl font-bold">{{ $order->reference }}</p>
        <p class="mt-1 text-sm text-stone-500">{{ __('messages.save_reference') }}</p>

        <ul class="mt-6 divide-y divide-stone-200 dark:divide-stone-800">
            @foreach ($order->items as $item)
                <li class="flex justify-between py-2 text-sm">
                    <span>{{ $item->product->name_en ?? 'Item' }} × {{ $item->quantity }}</span>
                    <span>AED {{ number_format((float) $item->line_total_aed, 2) }}</span>
                </li>
            @endforeach
        </ul>

        <div class="mt-4 flex justify-between border-t border-stone-200 pt-4 font-semibold dark:border-stone-800">
            <span>{{ __('messages.total') }}</span>
            <span>AED {{ number_format((float) $order->total_aed, 2) }}</span>
        </div>

        <div class="mt-4 flex justify-between text-sm">
            <span class="text-stone-500">{{ __('messages.payment_status') }}</span>
            <span>{{ __('messages.payment_'.$order->payment_status) }}</span>
        </div>

        <div class="mt-6 text-sm">
            <p class="font-medium">{{ __('messages.pickup_slot') }}</p>
            <p>{{ $order->slot->location->name_en ?? '' }}</p>
            <p>{{ \Illuminate\Support\Carbon::parse($order->slot->date)->toDateString() }} · {{ substr($order->slot->start_time, 0, 5) }}–{{ substr($order->slot->end_time, 0, 5) }}</p>
            <p class="text-stone-500">{{ $order->slot->location->address ?? '' }}</p>
        </div>
    </div>
</div>
@endsection