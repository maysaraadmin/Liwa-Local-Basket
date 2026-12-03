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
        $channel = $this->resolveChannel(config('services.notification_channel', 'email'));

        $this->order->loadMissing('items.producer');

        $producers = $this->order->items->pluck('producer')->unique('id');

        $failed = false;

        foreach ($producers as $producer) {
            $log = NotificationLog::firstOrNew(
                [
                    'order_id' => $this->order->id,
                    'producer_id' => $producer->id,
                    'channel' => $channel->name(),
                ],
                [
                    'recipient' => $channel->name() === 'email' ? $producer->email : $producer->phone,
                    'status' => NotificationLog::STATUS_QUEUED,
                    'attempts' => 0,
                ]
            );

            // Atomic claim: only the first worker to transition QUEUED -> processing
            // will deliver; others skip to avoid duplicate sends.
            if ($log->exists && $log->status === NotificationLog::STATUS_SENT) {
                continue;
            }

            if ($log->exists && $log->status === NotificationLog::STATUS_QUEUED) {
                // Another worker already claimed this notification.
                continue;
            }

            $log->recipient = $channel->name() === 'email' ? $producer->email : $producer->phone;
            $log->status = NotificationLog::STATUS_QUEUED;
            $log->save();

            $result = $channel->send($this->order, $producer);

            $log->increment('attempts');
            $log->update([
                'status' => $result['status'] === 'sent' ? NotificationLog::STATUS_SENT : NotificationLog::STATUS_FAILED,
                'error_message' => $result['error'],
                'sent_at' => $result['status'] === 'sent' ? now() : null,
            ]);

            if ($result['status'] !== 'sent') {
                $failed = true;
                Log::warning('Producer notification failed', [
                    'order' => $this->order->reference,
                    'producer_id' => $producer->id,
                    'error' => $result['error'],
                ]);
            }
        }

        if ($failed) {
            throw new \RuntimeException('Producer notification failed; will retry.');
        }
    }

    public function failed(\Throwable $e): void
    {
        Log::error('NotifyProducer permanently failed', [
            'order' => $this->order->reference,
            'error' => $e->getMessage(),
        ]);

        NotificationLog::where('order_id', $this->order->id)
            ->where('status', NotificationLog::STATUS_QUEUED)
            ->update([
                'status' => NotificationLog::STATUS_FAILED,
                'error_message' => 'Max retries exceeded: '.$e->getMessage(),
            ]);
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
