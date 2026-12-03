<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('messages.app_name') }}</title>
    @fonts
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-stone-50 text-stone-900 dark:bg-stone-950 dark:text-stone-100">
<header class="border-b border-stone-200 dark:border-stone-800">
    <nav class="mx-auto flex max-w-5xl items-center justify-between gap-4 px-4 py-4">
        <a href="{{ route('home') }}" class="text-lg font-semibold">
            {{ __('messages.app_name') }}
        </a>
        <div class="flex items-center gap-3 text-sm">
            <a href="{{ route('catalog') }}" class="hover:underline">{{ __('messages.catalog') }}</a>
            <a href="{{ route('catalog.producers') }}" class="hover:underline">{{ __('messages.producers') }}</a>
            <a href="{{ route('wishlist') }}" class="hover:underline">{{ __('messages.wishlist') }}</a>
            <a href="{{ route('basket') }}" class="hover:underline">{{ __('messages.basket') }}</a>
            <span class="text-stone-300 dark:text-stone-700">|</span>
            <a href="{{ route('locale', 'en') }}"
               class="rounded px-2 py-1 {{ app()->getLocale() === 'en' ? 'bg-emerald-600 text-white' : 'hover:bg-stone-200 dark:hover:bg-stone-800' }}">EN</a>
            <a href="{{ route('locale', 'ar') }}"
               class="rounded px-2 py-1 {{ app()->getLocale() === 'ar' ? 'bg-emerald-600 text-white' : 'hover:bg-stone-200 dark:hover:bg-stone-800' }}">AR</a>
        </div>
    </nav>
</header>

<main class="mx-auto max-w-5xl px-4 py-8">
    @yield('content')
</main>

<footer class="mx-auto max-w-5xl px-4 py-8 text-center text-xs text-stone-500">
    {{ __('messages.app_name') }} · {{ __('messages.tagline') }}
</footer>
</body>
</html>