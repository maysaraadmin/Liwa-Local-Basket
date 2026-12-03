@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold tracking-tight">{{ __('messages.our_producers') }}</h1>
<p class="mt-1 text-sm text-stone-500">{{ __('messages.producers_subtitle') }}</p>

<div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($producers as $producer)
        <a href="{{ route('catalog.producer', $producer) }}"
           class="card flex items-center gap-3 p-5 transition hover:-translate-y-0.5 hover:border-emerald-500">
            <span class="flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 text-lg font-semibold text-emerald-700 dark:bg-emerald-900 dark:text-emerald-200">
                {{ strtoupper(substr($producer->name_en, 0, 1)) }}
            </span>
            <span>
                <span class="block font-medium">{{ $producer->name_en }}</span>
                <span class="block text-sm text-stone-500">{{ $producer->name_ar }}</span>
            </span>
        </a>
    @empty
        <p class="text-stone-500">{{ __('messages.no_producers') }}</p>
    @endforelse
</div>
@endsection