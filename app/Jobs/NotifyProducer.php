<?php

namespace App\Jobs;

use App\Contracts\NotificationChannel;
use App\Models\NotificationLog;
use App\Models\Order;
use App\Notifications\Channels\EmailChannel;
use App\Notifications\Channels\TelegramChannel;
use App\Notifications\Channels\WhatsAppChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class NotifyProducer implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 3;

    public function __construct(public Order $order) {}

    public function backoff(): array
    {
        return [10, 30, 60];
    }

    public function handle(): void
    {
        $channelName = config('services.notification_channel', 'email');

        $channel = $this->resolveChannel($channelName);

        $producers = $this->order->items->pluck('producer')->unique('id');

        foreach ($producers as $producer) {
            $log = NotificationLog::create([
                'order_id' => $this->order->id,
                'producer_id' => $producer->id,
                'channel' => $channel->name(),
                'recipient' => $channel->name() === 'email' ? $producer->email : $producer->phone,
                'status' => NotificationLog::STATUS_QUEUED,
                'attempts' => 0,
            ]);

            $result = $channel->send($this->order, $producer);

            $log->update([
                'status' => $result['status'] === 'sent' ? NotificationLog::STATUS_SENT : NotificationLog::STATUS_FAILED,
                'attempts' => $log->attempts + 1,
                'error_message' => $result['error'],
                'sent_at' => $result['status'] === 'sent' ? now() : null,
            ]);

            if ($result['status'] !== 'sent') {
                Log::warning('Producer notification failed', [
                    'order' => $this->order->reference,
                    'producer_id' => $producer->id,
                    'error' => $result['error'],
                ]);
            }
        }
    }

    protected function resolveChannel(string $name): NotificationChannel
    {
        return match ($name) {
            'whatsapp' => new WhatsAppChannel,
            'telegram' => new TelegramChannel,
            default => new EmailChannel,
        };
    }
}
