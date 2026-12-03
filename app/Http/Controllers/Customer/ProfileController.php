<?php

namespace App\Http\Controllers\Customer;

use App\Actions\PlaceOrder;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        return view('customer.profile', ['customer' => $request->user('customer')]);
    }

    public function update(Request $request): RedirectResponse
    {
        $customer = $request->user('customer');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('customers', 'email')->ignore($customer->id)],
            'phone' => ['required', 'string', 'max:32'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        // Normalize to match the format stored on orders (see Customer::orders()).
        $phone = app(PlaceOrder::class)->normalizePhone($validated['phone']);

        if ($phone === null) {
            throw ValidationException::withMessages(['phone' => __('messages.invalid_phone')]);
        }

        if (Customer::where('phone', $phone)->where('id', '!=', $customer->id)->exists()) {
            throw ValidationException::withMessages(['phone' => __('messages.phone_taken')]);
        }

        $customer->name = $validated['name'];
        $customer->email = $validated['email'] ?? null;
        $customer->phone = $phone;

        if (! empty($validated['password'])) {
            $customer->password = Hash::make($validated['password']);
        }

        $customer->save();

        return redirect()->route('profile')->with('status', __('messages.profile_updated'));
    }
}
