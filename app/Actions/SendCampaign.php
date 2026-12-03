<?php

namespace App\Actions;

use App\Models\Campaign;
use App\Models\CampaignEvent;
use App\Models\NotificationLog;
use App\Models\OptOut;
use App\Models\Order;

class SendCampaign
{
    public function execute(Campaign $campaign): int
    {
        $link = route('reorder', $campaign->slug);
        $message = str_replace('{link}', $link, $campaign->message_template);

        $channelConfigured = $this->isChannelConfigured(config('services.notification_channel', 'email'));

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
            ->orderBy('customer_phone');

        $sent = 0;

        // Process in chunks so memory stays bounded.
        $orders->chunk(500, function ($chunk) use (&$sent, $campaign, $channelConfigured) {
            $hashes = $chunk->pluck('customer_phone')
                ->map(fn ($phone) => CampaignEvent::hashPhone($phone))
                ->all();

            $optOuts = OptOut::whereIn('phone_hash', $hashes)
                ->pluck('phone_hash')
                ->flip();

            foreach ($chunk as $order) {
                $phone = $order->customer_phone;
                $hash = CampaignEvent::hashPhone($phone);

                if ($optOuts->has($hash)) {
                    continue;
                }

                $delivered = $channelConfigured;

                $log = NotificationLog::firstOrNew(
                    [
                        'order_id' => $order->id,
                        'producer_id' => null,
                        'channel' => config('services.notification_channel', 'email'),
                    ],
                    [
                        'recipient' => $phone,
                        'status' => NotificationLog::STATUS_QUEUED,
                        'attempts' => 0,
                    ]
                );

                if ($log->exists && $log->status === NotificationLog::STATUS_SENT) {
                    continue;
                }

                if (! $log->exists) {
                    $log->save();
                }

                $log->recipient = $phone;
                $log->status = NotificationLog::STATUS_QUEUED;
                $log->increment('attempts');

                $status = $delivered ? NotificationLog::STATUS_SENT : NotificationLog::STATUS_FAILED;

                $log->update([
                    'status' => $status,
                    'error_message' => $delivered ? null : 'Channel not configured',
                    'sent_at' => $delivered ? now() : null,
                ]);

                CampaignEvent::create([
                    'campaign_id' => $campaign->id,
                    'event_type' => $delivered ? CampaignEvent::TYPE_SENT : CampaignEvent::TYPE_FAILED,
                    'customer_phone_hash' => $hash,
                    'order_id' => $order->id,
                    'occurred_at' => now(),
                ]);

                if ($delivered) {
                    $sent++;
                }
            }
        });

        $campaign->update(['sent_at' => now()]);

        return $sent;
    }

    private function isChannelConfigured(string $name): bool
    {
        return match ($name) {
            'whatsapp' => filled(config('services.whatsapp.endpoint')),
            'telegram' => filled(config('services.telegram.bot_token')),
            default => true,
        };
    }
}
