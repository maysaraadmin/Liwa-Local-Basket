@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold">{{ __('messages.checkout') }}</h1>

<div class="mt-6 grid gap-8 lg:grid-cols-2">
    <form method="POST" action="{{ route('checkout.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label for="name" class="block text-sm font-medium">{{ __('messages.full_name') }}</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required
                   class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 dark:border-stone-700 dark:bg-stone-900">
            @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="phone" class="block text-sm font-medium">{{ __('messages.phone_number') }}</label>
            <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required
                   class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 dark:border-stone-700 dark:bg-stone-900">
            @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="pickup_slot_id" class="block text-sm font-medium">{{ __('messages.pickup_slot') }}</label>
            <select id="pickup_slot_id" name="pickup_slot_id" required
                    class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 dark:border-stone-700 dark:bg-stone-900">
                @forelse ($slots as $slot)
                    <option value="{{ $slot->id }}" @selected(old('pickup_slot_id') == $slot->id)>
                        {{ $slot->location->name_en }} — {{ \Illuminate\Support\Carbon::parse($slot->date)->toDateString() }} {{ substr($slot->start_time, 0, 5) }}–{{ substr($slot->end_time, 0, 5) }}
                    </option>
                @empty
                    <option value="">{{ __('messages.no_slots') }}</option>
                @endforelse
            </select>
            @error('pickup_slot_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="notes" class="block text-sm font-medium">{{ __('messages.notes') }}</label>
            <textarea id="notes" name="notes" rows="2"
                      class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 dark:border-stone-700 dark:bg-stone-900">{{ old('notes') }}</textarea>
        </div>

        <div class="rounded-lg bg-stone-100 p-4 dark:bg-stone-900">
            <label class="flex items-start gap-3">
                <input type="checkbox" name="consent" value="1" required
                       class="mt-1 h-5 w-5 rounded border-stone-300">
                <span class="text-sm">{{ __('messages.consent') }}</span>
            </label>
            @error('consent') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            <p class="mt-2 text-xs text-stone-500">{{ __('messages.privacy_note') }}</p>
        </div>

        <fieldset>
            <legend class="block text-sm font-medium">{{ __('messages.payment_method') }}</legend>
            <div class="mt-2 space-y-2">
                <label class="flex items-center gap-3 text-sm">
                    <input type="radio" name="payment_method" value="pickup" @checked(old('payment_method', 'pickup') === 'pickup')>
                    <span>{{ __('messages.pay_at_pickup') }}</span>
                </label>
                <label class="flex items-center gap-3 text-sm">
                    <input type="radio" name="payment_method" value="card" @checked(old('payment_method') === 'card')>
                    <span>{{ __('messages.pay_online_card') }}</span>
                </label>
            </div>
        </fieldset>

        <button type="submit" class="rounded-lg bg-emerald-600 px-6 py-3 font-medium text-white hover:bg-emerald-700">
            {{ __('messages.submit_order') }}
        </button>
    </form>

    <aside>
        <h2 class="text-lg font-semibold">{{ __('messages.order_summary') }}</h2>
        <ul class="mt-4 divide-y divide-stone-200 dark:divide-stone-800">
            @foreach ($lines as $line)
                <li class="flex justify-between py-2 text-sm">
                    <span>
                        {{ $line['product']->name_en }}
                        @if ($line['variant']) ({{ $line['variant']->displayName() }}) @endif
                        × {{ $line['quantity'] }}
                    </span>
                    <span>AED {{ number_format((float) $line['line_total'], 2) }}</span>
                </li>
            @endforeach
        </ul>
        <div class="mt-4 space-y-2 border-t border-stone-200 pt-4 dark:border-stone-800">
            <div class="flex justify-between">
                <span>{{ __('messages.subtotal') }}</span>
                <span>AED {{ number_format((float) $subtotal, 2) }}</span>
            </div>
            @if ($discount > 0)
                <div class="flex justify-between text-emerald-700 dark:text-emerald-400">
                    <span>{{ __('messages.discount') }} {{ $discountCode ? '('.$discountCode.')' : '' }}</span>
                    <span>− AED {{ number_format((float) $discount, 2) }}</span>
                </div>
            @endif
            <div class="flex justify-between font-semibold">
                <span>{{ __('messages.total') }}</span>
                <span>AED {{ number_format((float) $total, 2) }}</span>
            </div>
        </div>
    </aside>
</div>
@endsection