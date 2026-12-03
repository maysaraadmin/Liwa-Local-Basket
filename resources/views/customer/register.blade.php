@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-md">
    <div class="card p-8">
        <h1 class="text-2xl font-bold tracking-tight">{{ __('messages.create_account') }}</h1>
        <p class="mt-1 text-sm text-stone-500">{{ __('messages.register_subtitle') }}</p>

        <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="name" class="label">{{ __('messages.full_name') }}</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus class="input mt-1">
                @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="label">{{ __('messages.email') }}</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" class="input mt-1">
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="phone" class="label">{{ __('messages.phone_number') }}</label>
                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required class="input mt-1">
                @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="label">{{ __('messages.password') }}</label>
                <input id="password" name="password" type="password" required class="input mt-1">
                @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password_confirmation" class="label">{{ __('messages.confirm_password') }}</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required class="input mt-1">
            </div>

            <button type="submit" class="btn-primary w-full py-3">{{ __('messages.create_account') }}</button>
        </form>

        <p class="mt-6 text-center text-sm text-stone-500">
            {{ __('messages.already_have_account') }}
            <a href="{{ route('login') }}" class="font-medium text-emerald-700 hover:underline dark:text-emerald-400">{{ __('messages.login') }}</a>
        </p>
    </div>
</div>
@endsection