@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-md">
    <div class="card p-8">
        <h1 class="text-2xl font-bold tracking-tight">{{ __('messages.welcome_back') }}</h1>
        <p class="mt-1 text-sm text-stone-500">{{ __('messages.login_subtitle') }}</p>

        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="login" class="label">{{ __('messages.email') }} / {{ __('messages.phone_number') }}</label>
                <input id="login" name="login" type="text" value="{{ old('login') }}" required autofocus class="input mt-1">
                @error('login') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="label">{{ __('messages.password') }}</label>
                <input id="password" name="password" type="password" required class="input mt-1">
            </div>

            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-stone-300">
                <span>{{ __('messages.remember_me') }}</span>
            </label>

            <button type="submit" class="btn-primary w-full py-3">{{ __('messages.login') }}</button>
        </form>

        <p class="mt-2 text-right text-sm">
            <a href="{{ route('password.request') }}" class="text-sm text-emerald-700 hover:underline dark:text-emerald-400">{{ __('messages.forgot_password') }}</a>
        </p>

        <p class="mt-6 text-center text-sm text-stone-500">
            {{ __('messages.no_account') }}
            <a href="{{ route('register') }}" class="font-medium text-emerald-700 hover:underline dark:text-emerald-400">{{ __('messages.create_account') }}</a>
        </p>
    </div>
</div>
@endsection