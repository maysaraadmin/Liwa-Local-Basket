@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-md">
    <div class="card p-8">
        <h1 class="text-2xl font-bold tracking-tight">{{ __('messages.forgot_password') }}</h1>
        <p class="mt-1 text-sm text-stone-500">{{ __('messages.reset_password_subtitle') }}</p>

        @if (session('status'))
            <div class="mt-4 mb-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-800 dark:bg-emerald-950 dark:text-emerald-200">
                <span>{{ session('status') }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="email" class="label">{{ __('messages.email') }}</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="input mt-1">
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="btn-primary w-full py-3">{{ __('messages.send_reset_link') }}</button>
        </form>

        <p class="mt-6 text-center text-sm text-stone-500">
            {{ __('messages.remember_password') }}
            <a href="{{ route('login') }}" class="font-medium text-emerald-700 hover:underline dark:text-emerald-400">{{ __('messages.login') }}</a>
        </p>
    </div>
</div>
@endsection
