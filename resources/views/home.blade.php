@extends('layouts.app')

@section('content')
<section class="py-12 text-center">
    <h1 class="text-3xl font-bold sm:text-4xl">{{ __('messages.shop_local') }}</h1>
    <p class="mx-auto mt-4 max-w-2xl text-stone-600 dark:text-stone-400">{{ __('messages.tagline') }}</p>
    <a href="{{ route('catalog') }}"
       class="mt-8 inline-block rounded-lg bg-emerald-600 px-6 py-3 font-medium text-white hover:bg-emerald-700">
        {{ __('messages.browse_catalog') }}
    </a>
</section>
@endsection