<?php

namespace App\Notifications\Channels;

use App\Contracts\NotificationChannel;
use App\Models\Order;
use App\Models\Producer;

class TelegramChannel implements NotificationChannel
{
    public function name(): string
    {
        return 'telegram';
    }

    public function send(Order $order, Producer $producer): array
    {
        if (blank(config('services.telegram.bot_token'))) {
            return ['status' => 'failed', 'error' => 'Telegram bot token not configured'];
        }

        // TODO: send via the Telegram Bot API.

        return ['status' => 'sent', 'error' => null];
    }

    public function sendToCustomer(Order $order, string $phone, string $message): array
    {
        if (blank(config('services.telegram.bot_token'))) {
            return ['status' => 'failed', 'error' => 'Telegram bot token not configured'];
        }

        // TODO: send via the Telegram Bot API.

        return ['status' => 'sent', 'error' => null];
    }
}
