@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold tracking-tight">{{ __('messages.profile') }}</h1>

<form method="POST" action="{{ route('profile') }}" class="card mt-6 max-w-xl space-y-4 p-6">
    @csrf
    @method('PATCH')

    <div>
        <label for="name" class="label">{{ __('messages.full_name') }}</label>
        <input id="name" name="name" type="text" value="{{ old('name', $customer->name) }}" required class="input mt-1">
        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="email" class="label">{{ __('messages.email') }}</label>
        <input id="email" name="email" type="email" value="{{ old('email', $customer->email) }}" class="input mt-1">
        @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="phone" class="label">{{ __('messages.phone_number') }}</label>
        <input id="phone" name="phone" type="tel" value="{{ old('phone', $customer->phone) }}" required class="input mt-1">
        @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="border-t border-stone-200 pt-4 dark:border-stone-800">
        <label for="password" class="label">{{ __('messages.new_password') }}</label>
        <input id="password" name="password" type="password" class="input mt-1">
        @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="password_confirmation" class="label">{{ __('messages.confirm_password') }}</label>
        <input id="password_confirmation" name="password_confirmation" type="password" class="input mt-1">
    </div>

    <button type="submit" class="btn-primary">{{ __('messages.update_profile') }}</button>
</form>
@endsection