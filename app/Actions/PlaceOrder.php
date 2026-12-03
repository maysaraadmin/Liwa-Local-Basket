<?php

namespace App\Actions;

use App\Jobs\NotifyProducer;
use App\Models\Campaign;
use App\Models\CampaignEvent;
use App\Models\DiscountCode;
use App\Models\Order;
use App\Models\PickupSlot;
use App\Notifications\OrderConfirmationNotification;
use App\Services\OrderCalculator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PlaceOrder
{
    public const CONSENT_VERSION = 'v1';

    public function __construct(
        private OrderCalculator $calculator
    ) {}

    /**
     * @param  array{name: string, phone: string, pickup_slot_id: int, notes: ?string, consent: bool, locale: string, source_qr_slug: ?string, payment_method?: string, discount_code?: ?string}  $data
     * @param  array<int|string, int>  $basket  product_id => quantity
     */
    public function execute(array $data, array $basket): Order
    {
        $phone = $this->normalizePhone($data['phone']);

        if ($phone === null) {
            throw ValidationException::withMessages(['phone' => __('messages.invalid_phone')]);
        }

        if (! ($data['consent'] ?? false)) {
            throw ValidationException::withMessages(['consent' => __('messages.consent_required')]);
        }

        $slot = PickupSlot::with('location')->find($data['pickup_slot_id']);

        if (! $slot || ! $slot->isSelectable()) {
            throw ValidationException::withMessages(['pickup_slot_id' => __('messages.no_slots')]);
        }

        $discount = ($data['discount_code'] ?? null)
            ? DiscountCode::where('code', $data['discount_code'])->first()
            : null;

        $calculation = $this->calculator->calculateForOrder($basket, $discount);

        if ($calculation['items'] === []) {
            throw ValidationException::withMessages(['basket' => __('messages.empty_basket')]);
        }

        return DB::transaction(function () use ($data, $phone, $slot, $calculation, $discount) {
            $reference = 'LLB-'.str_pad((string) ((int) Order::max('id') + 1), 4, '0', STR_PAD_LEFT);
            $paymentMethod = ($data['payment_method'] ?? 'pickup') === 'card' ? 'card' : 'pickup';

            $order = Order::create([
                'reference' => $reference,
                'customer_name' => $data['name'],
                'customer_phone' => $phone,
                'consent_given' => true,
                'consent_version' => self::CONSENT_VERSION,
                'consent_at' => now(),
                'pickup_slot_id' => $slot->id,
                'notes' => $data['notes'] ?? null,
                'status' => Order::STATUS_PENDING,
                'locale' => $data['locale'] ?? app()->getLocale(),
                'source_qr_slug' => $data['source_qr_slug'] ?? null,
                'total_aed' => $calculation['total'],
                'discount_code' => $discount?->code,
                'discount_aed' => $calculation['discount'],
                'payment_method' => $paymentMethod,
                'payment_status' => $paymentMethod === 'card' ? 'awaiting' : 'unpaid',
            ]);

            $order->items()->createMany($calculation['items']);

            if ($discount) {
                $discount->increment('used_count');
            }

            if ($campaignSlug = session('campaign_slug')) {
                $campaign = Campaign::where('slug', $campaignSlug)->first();

                if ($campaign) {
                    CampaignEvent::create([
                        'campaign_id' => $campaign->id,
                        'event_type' => CampaignEvent::TYPE_ORDER,
                        'customer_phone_hash' => hash('sha256', $phone),
                        'order_id' => $order->id,
                        'occurred_at' => now(),
                    ]);
                }
            }

            NotifyProducer::dispatch($order);

            // Send customer confirmation notification (queued)
            $order->load('items.product', 'slot.location');
            $order->notify(new OrderConfirmationNotification($order));

            session()->forget(['basket', 'checkout_token', 'discount_code']);

            return $order->refresh();
        });
    }

    public function normalizePhone(string $raw): ?string
    {
        $digits = preg_replace('/[^0-9]/', '', $raw);

        if ($digits === null || $digits === '') {
            return null;
        }

        if (str_starts_with($digits, '00971')) {
            $digits = '971'.substr($digits, 5);
        } elseif (str_starts_with($digits, '+971')) {
            $digits = '971'.substr($digits, 4);
        } elseif (str_starts_with($digits, '971') && strlen($digits) === 12) {
            // already international
        } elseif (str_starts_with($digits, '0') && strlen($digits) === 10) {
            $digits = '971'.substr($digits, 1);
        }

        return preg_match('/^9715[0-9]{8}$/', $digits) === 1 ? '+'.$digits : null;
    }
}
