<?php

namespace App\Actions;

use App\Models\Campaign;
use App\Models\CampaignEvent;
use App\Models\OptOut;
use App\Models\Order;

class SendCampaign
{
    public function execute(Campaign $campaign): int
    {
        $link = route('reorder', $campaign->slug);
        $message = str_replace('{link}', $link, $campaign->message_template);

        $optOuts = OptOut::pluck('phone_hash')->flip();

        $orders = Order::query()
            ->where('consent_given', true)
            ->when($campaign->audience_type === 'by_producer', function ($query) use ($campaign) {
                $producerId = $campaign->audience_filter['producer_id'] ?? null;
                $query->whereHas('items', fn ($q) => $q->where('producer_id', $producerId));
            })
            ->when($campaign->audience_type === 'by_product', function ($query) use ($campaign) {
                $productId = $campaign->audience_filter['product_id'] ?? null;
                $query->whereHas('items', fn ($q) => $q->where('product_id', $productId));
            })
            ->distinct()
            ->pluck('customer_phone');

        $sent = 0;

        foreach ($orders as $phone) {
            $hash = hash('sha256', $phone);

            if ($optOuts->has($hash)) {
                continue;
            }

            CampaignEvent::create([
                'campaign_id' => $campaign->id,
                'event_type' => CampaignEvent::TYPE_SENT,
                'customer_phone_hash' => $hash,
                'occurred_at' => now(),
            ]);

            $sent++;
        }

        $campaign->update(['sent_at' => now()]);

        return $sent;
    }
}
