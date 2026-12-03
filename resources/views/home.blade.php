@extends('layouts.app')

@section('content')
@php
    $festivalDate = \Illuminate\Support\Carbon::parse('2026-12-11');
    $daysToGo = max(0, now()->startOfDay()->diffInDays($festivalDate->copy()->startOfDay(), false));
@endphp

<section class="rounded-2xl bg-gradient-to-br from-emerald-600 to-emerald-800 px-6 py-14 text-center text-white">
    <h1 class="text-3xl font-bold sm:text-4xl">{{ __('messages.shop_local') }}</h1>
    <p class="mx-auto mt-4 max-w-2xl text-emerald-50">{{ __('messages.tagline') }}</p>
    <div class="mt-6 inline-flex items-center gap-2 rounded-full bg-white/15 px-5 py-2 text-sm">
        <span>{{ __('messages.festival_countdown') }}</span>
        <span class="rounded-full bg-white px-3 py-1 font-bold text-emerald-700">{{ $daysToGo }}</span>
        <span>{{ __('messages.days_to_go') }}</span>
    </div>
    <div class="mt-8">
        <a href="{{ route('catalog') }}"
           class="inline-block rounded-lg bg-white px-6 py-3 font-medium text-emerald-700 hover:bg-emerald-50">
            {{ __('messages.browse_catalog') }}
        </a>
    </div>
</section>

@if ($categories->isNotEmpty())
<section class="mt-12">
    <h2 class="text-xl font-semibold">{{ __('messages.shop_by_category') }}</h2>
    <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
        @foreach ($categories as $category)
            <a href="{{ route('catalog.category', $category->slug) }}"
               class="rounded-xl border border-stone-200 bg-white px-4 py-6 text-center font-medium hover:border-emerald-500 hover:text-emerald-700 dark:border-stone-800 dark:bg-stone-900">
                {{ $category->name_en }}
            </a>
        @endforeach
    </div>
</section>
@endif

@if ($featured->isNotEmpty())
<section class="mt-12">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-semibold">{{ __('messages.featured') }}</h2>
        <a href="{{ route('catalog') }}" class="text-sm text-emerald-700 hover:underline dark:text-emerald-400">{{ __('messages.view_all') }}</a>
    </div>
    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($featured as $product)
            @include('partials.product-card', ['product' => $product])
        @endforeach
    </div>
</section>
@endif

@if ($producers->isNotEmpty())
<section class="mt-12">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-semibold">{{ __('messages.our_producers') }}</h2>
        <a href="{{ route('catalog.producers') }}" class="text-sm text-emerald-700 hover:underline dark:text-emerald-400">{{ __('messages.view_all') }}</a>
    </div>
    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($producers as $producer)
            <a href="{{ route('catalog.producer', $producer) }}"
               class="flex items-center gap-3 rounded-xl border border-stone-200 bg-white p-4 hover:border-emerald-500 dark:border-stone-800 dark:bg-stone-900">
                <span class="flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 font-semibold text-emerald-700 dark:bg-emerald-900 dark:text-emerald-200">
                    {{ strtoupper(substr($producer->name_en, 0, 1)) }}
                </span>
                <span>
                    <span class="block font-medium">{{ $producer->name_en }}</span>
                    <span class="block text-sm text-stone-500">{{ $producer->name_ar }}</span>
                </span>
            </a>
        @endforeach
    </div>
</section>
@endif

@if ($testimonials->isNotEmpty())
<section class="mt-12">
    <h2 class="text-xl font-semibold">{{ __('messages.testimonials') }}</h2>
    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
        @foreach ($testimonials as $testimonial)
            <figure class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
                <div class="text-amber-500">{{ str_repeat('★', (int) $testimonial->rating) }}</div>
                <blockquote class="mt-2 text-sm text-stone-600 dark:text-stone-300">{{ $testimonial->content() }}</blockquote>
                <figcaption class="mt-3 text-sm font-medium">{{ $testimonial->author_name }}</figcaption>
            </figure>
        @endforeach
    </div>
</section>
@endif
@endsection