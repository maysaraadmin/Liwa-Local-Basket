@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold tracking-tight">{{ __('messages.pickup_locations') }}</h1>
        <p class="text-sm text-stone-500">{{ __('messages.locations_subtitle') }}</p>
    </div>
    @if ($customer->preferredLocation)
        <span class="badge bg-emerald-100 text-emerald-800 dark:bg-emerald-900 dark:text-emerald-200">
            {{ __('messages.preferred_location') }}: {{ $customer->preferredLocation->name_en }}
        </span>
    @endif
</div>

<div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
    @forelse ($locations as $location)
        <div class="card flex items-center justify-between gap-4 p-5">
            <div>
                <p class="font-medium">{{ $location->name_en }}</p>
                <p class="text-sm text-stone-500">{{ $location->name_ar }}</p>
                <p class="text-sm text-stone-500">{{ $location->address }}</p>
            </div>
            @if ($customer->preferred_location_id === $location->id)
                <span class="badge bg-emerald-100 text-emerald-800 dark:bg-emerald-900 dark:text-emerald-200">{{ __('messages.preferred_location') }}</span>
            @else
                <form method="POST" action="{{ route('locations.preferred', $location) }}">
                    @csrf
                    <button type="submit" class="btn-secondary whitespace-nowrap">{{ __('messages.set_preferred') }}</button>
                </form>
            @endif
        </div>
    @empty
        <p class="text-stone-500">{{ __('messages.no_locations') }}</p>
    @endforelse
</div>
@endsection