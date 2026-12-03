<?php

namespace App\Actions;

use App\Http\Requests\Customer\PlaceOrderRequest;
use App\Jobs\NotifyProducer;
use App\Models\Campaign;
use App\Models\CampaignEvent;
use App\Models\DiscountCode;
use App\Models\Order;
use App\Models\PickupSlot;
use App\Notifications\OrderConfirmationNotification;
use App\Services\OrderCalculator;
use App\Support\Phone;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PlaceOrder
{
    public const CONSENT_VERSION = 'v1';

    public function __construct(
        private OrderCalculator $calculator
    ) {}

    /**
     * @param  PlaceOrderRequest|array{name: string, phone: string, pickup_slot_id: int, notes: ?string, consent: bool, locale: string, source_qr_slug: ?string, campaign_slug?: ?string, customer_id?: ?int, payment_method?: string, discount_code?: ?string}  $request
     * @param  array<int|string, int>  $basket  product_id => quantity
     */
    public function execute(PlaceOrderRequest|array $request, array $basket): Order
    {
        if ($request instanceof PlaceOrderRequest) {
            $data = $request->validatedData();
        } else {
            $data = $request;
        }

        $phone = $this->normalizePhone($data['phone'] ?? '');

        if ($phone === null) {
            throw ValidationException::withMessages(['phone' => __('messages.invalid_phone')]);
        }

        if (! ($data['consent'] ?? false)) {
            throw ValidationException::withMessages(['consent' => __('messages.consent_required')]);
        }

        $slot = PickupSlot::with('location')->find($data['pickup_slot_id'] ?? null);

        if (! $slot || ! $slot->isSelectable()) {
            throw ValidationException::withMessages(['pickup_slot_id' => __('messages.no_slots')]);
        }

        $discountCode = $data['discount_code'] ?? null;

        $discount = $discountCode
            ? DiscountCode::where('code', $discountCode)->first()
            : null;

        $calculation = $this->calculator->calculateForOrder($basket, $discount);

        if ($calculation['items'] === []) {
            throw ValidationException::withMessages(['basket' => __('messages.empty_basket')]);
        }

        return DB::transaction(function () use ($data, $phone, $slot, $calculation, $discount) {
            // Re-fetch the slot with a row lock so concurrent checkouts cannot
            // overbook it (TOCTOU race between isSelectable() and order creation).
            $slot = PickupSlot::with('location')
                ->whereKey($slot->id)
                ->lockForUpdate()
                ->first();

            if (! $slot || ! $slot->isSelectable()) {
                throw ValidationException::withMessages(['pickup_slot_id' => __('messages.no_slots')]);
            }

            $reference = 'LLB-'.Str::ulid();
            $paymentMethod = ($data['payment_method'] ?? 'pickup') === 'card' ? 'card' : 'pickup';

            $order = Order::create([
                'reference' => $reference,
                'customer_id' => $data['customer_id'] ?? null,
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
                // Atomic, guarded increment so concurrent orders cannot exceed
                // max_uses. Unlimited codes (max_uses === null) always increment.
                $query = DiscountCode::whereKey($discount->id);

                if ($discount->max_uses !== null) {
                    $query->whereColumn('used_count', '<', 'max_uses');
                }

                if ($query->increment('used_count') !== 1) {
                    throw ValidationException::withMessages(['discount_code' => __('messages.invalid_discount')]);
                }
            }

            if ($campaignSlug = $data['campaign_slug'] ?? null) {
                $campaign = Campaign::where('slug', $campaignSlug)->first();

                if ($campaign) {
                    CampaignEvent::create([
                        'campaign_id' => $campaign->id,
                        'event_type' => CampaignEvent::TYPE_ORDER,
                        'customer_phone_hash' => CampaignEvent::hashPhone($phone),
                        'order_id' => $order->id,
                        'occurred_at' => now(),
                    ]);
                }
            }

            NotifyProducer::dispatch($order)->afterCommit();

            // Send customer confirmation notification (queued) after commit so a
            // worker never runs before the order/relations are persisted.
            DB::afterCommit(function () use ($order) {
                $order->load('items.product', 'slot.location');
                $order->notify(new OrderConfirmationNotification($order));
            });

            return $order->refresh();
        });
    }

    public function normalizePhone(string $raw): ?string
    {
        return Phone::normalize($raw);
    }
}
