@extends('layouts.app')

@section('content')
<div class="card p-6">
    <h1 class="text-2xl font-bold tracking-tight">{{ $campaign->name }}</h1>
    <p class="mt-2 text-stone-600 dark:text-stone-400">{{ str_replace('{link}', $link, $campaign->message_template) }}</p>
</div>

@if ($products->isEmpty())
    <div class="card mt-6 p-10 text-center text-stone-500">{{ __('messages.no_products') }}</div>
@else
    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($products as $product)
            @include('partials.product-card', ['product' => $product])
        @endforeach
    </div>
@endif

<div class="card mt-10 p-6">
    <form method="POST" action="{{ route('reorder.opt-out', $campaign->slug) }}" class="flex flex-col gap-2 sm:flex-row sm:items-end">
        @csrf
        <div class="flex-1">
            <label for="optout-phone" class="label">{{ __('messages.phone_number') }}</label>
            <input id="optout-phone" name="phone" type="tel" required class="input mt-1">
        </div>
        <button type="submit" class="btn-secondary">{{ __('messages.opt_out') }}</button>
    </form>
</div>
@endsection