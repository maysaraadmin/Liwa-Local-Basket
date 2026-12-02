<?php

namespace App\Notifications\Channels;

use App\Contracts\NotificationChannel;
use App\Models\Order;
use App\Models\Producer;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailChannel implements NotificationChannel
{
    public function name(): string
    {
        return 'email';
    }

    public function send(Order $order, Producer $producer): array
    {
        try {
            $items = $order->items->map(fn ($item) => sprintf(
                '- %s x%d = AED %s',
                $item->product->name_en ?? 'Item',
                $item->quantity,
                number_format((float) $item->line_total_aed, 2),
            ))->implode("\n");

            $slot = $order->slot;
            $body = sprintf(
                "New order %s\nItems:\n%s\nPickup: %s %s-%s\nTotal: AED %s",
                $order->reference,
                $items,
                optional($slot)->date,
                optional($slot)->start_time,
                optional($slot)->end_time,
                number_format((float) $order->total_aed, 2),
            );

            Mail::raw($body, function ($message) use ($producer, $order) {
                $message->to($producer->email)
                    ->subject('New order '.$order->reference.' - Liwa Local Basket');
            });

            return ['status' => 'sent', 'error' => null];
        } catch (\Throwable $e) {
            Log::error('Email notification failed: '.$e->getMessage());

            return ['status' => 'failed', 'error' => $e->getMessage()];
        }
    }
}
