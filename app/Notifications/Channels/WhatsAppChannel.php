<?php

namespace App\Notifications\Channels;

use App\Contracts\NotificationChannel;
use App\Models\Order;
use App\Models\Producer;

class WhatsAppChannel implements NotificationChannel
{
    public function name(): string
    {
        return 'whatsapp';
    }

    public function send(Order $order, Producer $producer): array
    {
        // Placeholder for a self-hosted WhatsApp gateway integration.
        // When the gateway is not configured the channel reports a failure so
        // the admin can fall back to manual relay (SRS FR-26, FR-28).
        if (blank(config('services.whatsapp.endpoint'))) {
            return ['status' => 'failed', 'error' => 'WhatsApp gateway not configured'];
        }

        // TODO: dispatch to the self-hosted gateway HTTP API.

        return ['status' => 'sent', 'error' => null];
    }

    public function sendToCustomer(Order $order, string $phone, string $message): array
    {
        if (blank(config('services.whatsapp.endpoint'))) {
            return ['status' => 'failed', 'error' => 'WhatsApp gateway not configured'];
        }

        // TODO: dispatch to the self-hosted gateway HTTP API.

        return ['status' => 'sent', 'error' => null];
    }
}
