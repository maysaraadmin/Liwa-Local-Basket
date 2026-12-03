@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-md">
    <div class="card p-8">
        <h1 class="text-2xl font-bold tracking-tight">{{ __('messages.reset_password') }}</h1>
        <p class="mt-1 text-sm text-stone-500">{{ __('messages.enter_new_password') }}</p>

        <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email }}">

            <div>
                <label for="email" class="label">{{ __('messages.email') }}</label>
                <input id="email" name="email" type="email" value="{{ $email }}" readonly class="input mt-1 bg-stone-100 dark:bg-stone-800">
            </div>

            <div>
                <label for="password" class="label">{{ __('messages.password') }}</label>
                <input id="password" name="password" type="password" required class="input mt-1">
                @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password_confirmation" class="label">{{ __('messages.confirm_password') }}</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required class="input mt-1">
                @error('password_confirmation') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="btn-primary w-full py-3">{{ __('messages.reset_password') }}</button>
        </form>

        <p class="mt-6 text-center text-sm text-stone-500">
            {{ __('messages.remember_password') }}
            <a href="{{ route('login') }}" class="font-medium text-emerald-700 hover:underline dark:text-emerald-400">{{ __('messages.login') }}</a>
        </p>
    </div>
</div>
@endsection
