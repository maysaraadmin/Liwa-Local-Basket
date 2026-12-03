<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Carbon;

class OrderConfirmationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private Order $order
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $order = $this->order->load(['items.product', 'slot.location']);

        $mail = (new MailMessage)
            ->subject(__('messages.order_confirmation_subject', ['reference' => $order->reference]))
            ->greeting(__('messages.hello', ['name' => $order->customer_name]))
            ->line(__('messages.order_confirmation_body', ['reference' => $order->reference]))
            ->line(__('messages.order_total', ['total' => 'AED '.number_format((float) $order->total_aed, 2)]))
            ->line(__('messages.pickup_details', [
                'location' => optional(optional($order->slot)->location)->name_en ?? __('messages.unknown_location'),
                'address' => optional(optional($order->slot)->location)->address ?? __('messages.unknown_address'),
                'date' => optional($order->slot)?->date ? Carbon::parse($order->slot->date)->toDateString() : __('messages.unknown_date'),
                'time' => optional($order->slot) ? substr($order->slot->start_time, 0, 5).'–'.substr($order->slot->end_time, 0, 5) : __('messages.unknown_time'),
            ]));

        foreach ($order->items as $item) {
            $mail->line("{$item->product->name_en} × {$item->quantity} — AED ".number_format((float) $item->line_total_aed, 2));
        }

        if ($order->payment_method === 'card') {
            $mail->line(__('messages.payment_status', ['status' => __("messages.payment_{$order->payment_status}")]));
        } else {
            $mail->line(__('messages.pay_at_pickup'));
        }

        $mail->action(__('messages.view_order'), url("/orders/{$order->reference}"))
            ->line(__('messages.thank_you'));

        return $mail;
    }
}
