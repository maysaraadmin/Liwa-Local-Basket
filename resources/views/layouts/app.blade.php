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
<body class="flex min-h-screen flex-col bg-stone-50 text-stone-900 dark:bg-stone-950 dark:text-stone-100">
<a href="#content" class="sr-only focus:not-sr-only focus:absolute focus:start-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-emerald-600 focus:px-4 focus:py-2 focus:text-white">
    {{ __('messages.skip_to_content') }}
</a>

<header class="sticky top-0 z-40 border-b border-stone-200/70 bg-stone-50/80 backdrop-blur dark:border-stone-800/70 dark:bg-stone-950/80">
    <nav class="mx-auto flex max-w-5xl items-center justify-between gap-4 px-4 py-3">
        <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-semibold">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-600 text-white">{{ __('messages.brand_mark') }}</span>
            <span>{{ __('messages.app_name') }}</span>
        </a>
        <div class="flex items-center gap-1 text-sm sm:gap-2">
            <a href="{{ route('catalog') }}" class="rounded-lg px-3 py-2 hover:bg-stone-200 dark:hover:bg-stone-800">{{ __('messages.catalog') }}</a>
            <a href="{{ route('catalog.producers') }}" class="hidden rounded-lg px-3 py-2 hover:bg-stone-200 sm:inline-block dark:hover:bg-stone-800">{{ __('messages.producers') }}</a>
            <a href="{{ route('wishlist') }}" class="rounded-lg px-3 py-2 hover:bg-stone-200 dark:hover:bg-stone-800">{{ __('messages.wishlist') }}</a>
            <a href="{{ route('basket') }}" class="rounded-lg px-3 py-2 hover:bg-stone-200 dark:hover:bg-stone-800">{{ __('messages.basket') }}</a>
            @auth('customer')
                <a href="{{ route('dashboard') }}" class="hidden rounded-lg px-3 py-2 hover:bg-stone-200 sm:inline-block dark:hover:bg-stone-800">{{ __('messages.dashboard') }}</a>
                <a href="{{ route('locations') }}" class="hidden rounded-lg px-3 py-2 hover:bg-stone-200 md:inline-block dark:hover:bg-stone-800">{{ __('messages.locations') }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-lg px-3 py-2 hover:bg-stone-200 dark:hover:bg-stone-800">{{ __('messages.logout') }}</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 hover:bg-stone-200 dark:hover:bg-stone-800">{{ __('messages.login') }}</a>
                <a href="{{ route('register') }}" class="rounded-lg bg-emerald-600 px-3 py-2 text-white hover:bg-emerald-700">{{ __('messages.register') }}</a>
            @endauth
            <span class="mx-1 hidden text-stone-300 sm:inline dark:text-stone-700">|</span>
            <a href="{{ route('locale', 'en') }}"
               class="rounded-lg px-2 py-1 {{ app()->getLocale() === 'en' ? 'bg-emerald-600 text-white' : 'hover:bg-stone-200 dark:hover:bg-stone-800' }}">EN</a>
            <a href="{{ route('locale', 'ar') }}"
               class="rounded-lg px-2 py-1 {{ app()->getLocale() === 'ar' ? 'bg-emerald-600 text-white' : 'hover:bg-stone-200 dark:hover:bg-stone-800' }}">AR</a>
        </div>
    </nav>
</header>

<main id="content" class="mx-auto w-full max-w-5xl flex-1 px-4 py-8">
    @if (session('status'))
        <div class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-800 dark:bg-emerald-950 dark:text-emerald-200">
            <span>{{ session('status') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="mb-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-900 dark:bg-red-950 dark:text-red-200">
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @yield('content')
</main>

<footer class="border-t border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
    <div class="mx-auto flex max-w-5xl flex-col items-center justify-between gap-3 px-4 py-8 text-sm text-stone-500 sm:flex-row dark:text-stone-400">
        <p>{{ __('messages.app_name') }} · {{ __('messages.tagline') }}</p>
        <div class="flex items-center gap-4">
            <a href="{{ route('catalog') }}" class="hover:text-emerald-700 dark:hover:text-emerald-400">{{ __('messages.catalog') }}</a>
            <a href="{{ route('catalog.producers') }}" class="hover:text-emerald-700 dark:hover:text-emerald-400">{{ __('messages.producers') }}</a>
            <a href="{{ route('wishlist') }}" class="hover:text-emerald-700 dark:hover:text-emerald-400">{{ __('messages.wishlist') }}</a>
        </div>
    </div>
</footer>
</body>
</html>