<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\PickupLocation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(Request $request): View
    {
        return view('customer.locations', [
            'customer' => $request->user('customer'),
            'locations' => PickupLocation::active()->orderBy('name_en')->get(),
        ]);
    }

    public function setPreferred(Request $request, int $location): RedirectResponse
    {
        $customer = $request->user('customer');

        $location = PickupLocation::active()->findOrFail($location);
        $customer->preferred_location_id = $location->id;
        $customer->save();

        return redirect()->route('locations')->with('status', __('messages.location_updated'));
    }
}
