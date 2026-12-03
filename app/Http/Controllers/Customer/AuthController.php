<?php

namespace App\Http\Controllers\Customer;

use App\Actions\PlaceOrder;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('customer.login');
    }

    public function showRegister(): View
    {
        return view('customer.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:customers,email'],
            'phone' => ['required', 'string', 'max:32'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Store the phone in the same normalized format used on orders so guest
        // orders can be matched to this account (and backfilled) consistently.
        $phone = app(PlaceOrder::class)->normalizePhone($validated['phone']);

        if ($phone === null) {
            throw ValidationException::withMessages(['phone' => __('messages.invalid_phone')]);
        }

        if (Customer::where('phone', $phone)->exists()) {
            throw ValidationException::withMessages(['phone' => __('messages.phone_taken')]);
        }

        $customer = Customer::create([
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'phone' => $phone,
            'password' => Hash::make($validated['password']),
        ]);

        Auth::guard('customer')->login($customer);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('status', __('messages.registered'));
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $field = str_contains($credentials['login'], '@') ? 'email' : 'phone';
        $login = $credentials['login'];

        if ($field === 'phone') {
            $login = app(PlaceOrder::class)->normalizePhone($login);

            if ($login === null) {
                throw ValidationException::withMessages([
                    'login' => __('messages.auth_failed'),
                ]);
            }
        }

        $attempt = [$field => $login, 'password' => $credentials['password']];

        if (! Auth::guard('customer')->attempt($attempt, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'login' => __('messages.auth_failed'),
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('customer')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
