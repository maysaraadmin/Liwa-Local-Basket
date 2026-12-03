<?php

namespace App\Http\Controllers;

use App\Actions\PlaceOrder;
use App\Models\Campaign;
use App\Models\CampaignEvent;
use App\Models\OptOut;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReorderController extends Controller
{
    public function show(string $slug): View
    {
        $campaign = Campaign::where('slug', $slug)->firstOrFail();

        // Record at most one click per session per campaign so prefetchers and
        // repeated GETs do not inflate the click metric.
        $clickKey = 'campaign_click_'.$campaign->slug;

        if (! session()->has($clickKey)) {
            CampaignEvent::create([
                'campaign_id' => $campaign->id,
                'event_type' => CampaignEvent::TYPE_CLICK,
                'customer_phone_hash' => session('customer_phone_hash'),
                'occurred_at' => now(),
            ]);

            session([$clickKey => true]);
        }

        session(['campaign_slug' => $campaign->slug]);

        $products = Product::query()
            ->available()
            ->when($campaign->audience_type === 'by_producer', function ($query) use ($campaign) {
                $query->where('producer_id', $campaign->audience_filter['producer_id'] ?? 0);
            })
            ->when($campaign->audience_type === 'by_product', function ($query) use ($campaign) {
                $query->where('id', $campaign->audience_filter['product_id'] ?? 0);
            })
            ->with('producer')
            ->orderBy('name_en')
            ->get();

        return view('reorder.show', [
            'campaign' => $campaign,
            'products' => $products,
            'link' => route('reorder', $campaign->slug),
        ]);
    }

    public function optOut(Request $request, string $slug, PlaceOrder $placeOrder): RedirectResponse
    {
        Campaign::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:32'],
        ]);

        $phone = $placeOrder->normalizePhone($validated['phone']);

        if ($phone === null) {
            return redirect()->route('catalog')->with('error', __('messages.invalid_phone'));
        }

        $hash = CampaignEvent::hashPhone($phone);
        OptOut::updateOrCreate(['phone_hash' => $hash]);
        session(['customer_phone_hash' => $hash]);

        return redirect()->route('catalog')->with('status', __('messages.you_opted_out'));
    }
}
