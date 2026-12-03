@extends('layouts.app')

@section('content')
@php
    $festivalDate = \Illuminate\Support\Carbon::parse('2026-12-11');
    $daysToGo = max(0, now()->startOfDay()->diffInDays($festivalDate->copy()->startOfDay(), false));
@endphp

<section class="overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-600 via-emerald-700 to-emerald-900 px-6 py-16 text-center text-white shadow-lg">
    <p class="mx-auto mb-4 inline-flex items-center gap-2 rounded-full bg-white/15 px-4 py-1 text-xs font-medium">
        {{ __('messages.festival_countdown') }}
        <span class="rounded-full bg-white px-2 py-0.5 font-bold text-emerald-700">{{ $daysToGo }}</span>
        {{ __('messages.days_to_go') }}
    </p>
    <h1 class="text-3xl font-bold tracking-tight sm:text-5xl">{{ __('messages.shop_local') }}</h1>
    <p class="mx-auto mt-4 max-w-2xl text-emerald-50/90">{{ __('messages.tagline') }}</p>
    <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
        <a href="{{ route('catalog') }}" class="btn bg-white px-6 py-3 text-emerald-700 hover:bg-emerald-50">
            {{ __('messages.browse_catalog') }}
        </a>
        <a href="{{ route('catalog.producers') }}" class="btn border border-white/40 px-6 py-3 text-white hover:bg-white/10">
            {{ __('messages.our_producers') }}
        </a>
    </div>
</section>

<section class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
    @foreach (['trust_local', 'trust_pickup', 'trust_bilingual', 'trust_secure'] as $item)
        <div class="card flex items-center justify-center gap-2 px-3 py-4 text-center text-sm font-medium text-stone-700 dark:text-stone-200">
            <span class="text-emerald-600 dark:text-emerald-400">✓</span>
            <span>{{ __('messages.'.$item) }}</span>
        </div>
    @endforeach
</section>

@if ($categories->isNotEmpty())
<section class="mt-12">
    <h2 class="section-title">{{ __('messages.shop_by_category') }}</h2>
    <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
        @foreach ($categories as $category)
            <a href="{{ route('catalog.category', $category->slug) }}"
               class="card group flex flex-col items-center gap-2 px-4 py-8 text-center font-medium transition hover:-translate-y-0.5 hover:border-emerald-500 hover:text-emerald-700 dark:hover:text-emerald-400">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                <span>{{ $category->name_en }}</span>
            </a>
        @endforeach
    </div>
</section>
@endif

@if ($featured->isNotEmpty())
<section class="mt-12">
    <div class="flex items-center justify-between">
        <h2 class="section-title">{{ __('messages.featured') }}</h2>
        <a href="{{ route('catalog') }}" class="btn-ghost px-2 py-1 text-sm">{{ __('messages.view_all') }}</a>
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
        <h2 class="section-title">{{ __('messages.our_producers') }}</h2>
        <a href="{{ route('catalog.producers') }}" class="btn-ghost px-2 py-1 text-sm">{{ __('messages.view_all') }}</a>
    </div>
    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($producers as $producer)
            <a href="{{ route('catalog.producer', $producer) }}"
               class="card flex items-center gap-3 p-4 transition hover:-translate-y-0.5 hover:border-emerald-500">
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
    <h2 class="section-title">{{ __('messages.testimonials') }}</h2>
    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
        @foreach ($testimonials as $testimonial)
            <figure class="card p-5">
                <div class="text-amber-500">{{ str_repeat('★', (int) $testimonial->rating) }}</div>
                <blockquote class="mt-2 text-sm text-stone-600 dark:text-stone-300">{{ $testimonial->content() }}</blockquote>
                <figcaption class="mt-3 text-sm font-medium">{{ $testimonial->author_name }}</figcaption>
            </figure>
        @endforeach
    </div>
</section>
@endif
@endsection