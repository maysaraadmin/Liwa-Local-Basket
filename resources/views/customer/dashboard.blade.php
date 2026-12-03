@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold tracking-tight">{{ __('messages.dashboard') }}</h1>
        <p class="text-sm text-stone-500">{{ __('messages.welcome_back') }}, {{ $customer->name }}</p>
    </div>
    <a href="{{ route('logout') }}" class="btn-secondary"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">{{ __('messages.logout') }}</a>
    <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">@csrf</form>
</div>

<section class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
    <div class="card p-5">
        <p class="text-sm text-stone-500">{{ __('messages.total_orders') }}</p>
        <p class="mt-1 text-3xl font-bold">{{ $stats['total'] }}</p>
    </div>
    <div class="card p-5">
        <p class="text-sm text-stone-500">{{ __('messages.active_orders') }}</p>
        <p class="mt-1 text-3xl font-bold">{{ $stats['active'] }}</p>
    </div>
    <div class="card p-5">
        <p class="text-sm text-stone-500">{{ __('messages.total_spent') }}</p>
        <p class="mt-1 text-3xl font-bold">AED {{ number_format((float) $stats['spent'], 2) }}</p>
    </div>
</section>

<section class="mt-8">
    <h2 class="section-title">{{ __('messages.order_history') }}</h2>

    @if ($orders->isEmpty())
        <div class="card mt-4 p-10 text-center text-stone-500">{{ __('messages.no_orders') }}</div>
    @else
        <div class="card mt-4 divide-y divide-stone-200 dark:divide-stone-800">
            @foreach ($orders as $order)
                <a href="{{ route('orders.show', $order->reference) }}"
                   class="flex flex-col gap-1 p-4 transition hover:bg-stone-50 sm:flex-row sm:items-center sm:justify-between dark:hover:bg-stone-800/60">
                    <div>
                        <p class="font-medium">{{ $order->reference }}</p>
                        <p class="text-sm text-stone-500">
                            {{ $order->items->count() }} {{ __('messages.products') }} ·
                            {{ __('messages.payment_'.$order->payment_status) }}
                        </p>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="badge bg-stone-100 text-stone-700 dark:bg-stone-800 dark:text-stone-200">{{ $order->status }}</span>
                        <span class="font-semibold">AED {{ number_format((float) $order->total_aed, 2) }}</span>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</section>
@endsection