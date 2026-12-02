<?php

namespace Tests\Feature;

use App\Contracts\PaymentGateway;
use App\Models\Order;
use App\Models\PickupSlot;
use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        config(['services.stripe.webhook_secret' => 'whsec_test']);
    }

    private function slotId(): int
    {
        return PickupSlot::where('is_closed', false)->first()->id;
    }

    private function productId(): int
    {
        return Product::where('name_en', 'Premium Medjool Dates')->first()->id;
    }

    private function startCheckout(): string
    {
        $this->post('/basket', ['product_id' => $this->productId(), 'quantity' => 1]);
        $this->get('/checkout')->assertOk();

        return session('checkout_token');
    }

    private function makeOrder(string $status = 'awaiting', string $reference = 'cs_test_123'): Order
    {
        return Order::create([
            'reference' => 'LLB-'.rand(1000, 9999),
            'customer_name' => 'Test User',
            'customer_phone' => '+971501234567',
            'consent_given' => true,
            'consent_version' => 'v1',
            'consent_at' => now(),
            'pickup_slot_id' => PickupSlot::first()->id,
            'status' => Order::STATUS_PENDING,
            'locale' => 'en',
            'total_aed' => 45,
            'payment_method' => 'card',
            'payment_status' => $status,
            'payment_reference' => $reference,
        ]);
    }

    private function sign(string $payload): string
    {
        $timestamp = time();
        $signature = hash_hmac('sha256', $timestamp.'.'.$payload, 'whsec_test');

        return "t={$timestamp},v1={$signature}";
    }

    /** AC7.1.1 */
    public function test_a_c7_1_1_card_checkout_creates_awaiting_order_and_redirects(): void
    {
        $this->app->instance(PaymentGateway::class, new FakePaymentGateway('https://checkout.stripe.test/cs_test_abc'));

        $token = $this->startCheckout();

        $this->post('/checkout', [
            'name' => 'Test User', 'phone' => '0501234567', 'pickup_slot_id' => $this->slotId(),
            'consent' => '1', 'token' => $token, 'payment_method' => 'card',
        ])->assertRedirect('https://checkout.stripe.test/cs_test_abc');

        $order = Order::first();
        $this->assertSame('card', $order->payment_method);
        $this->assertSame('awaiting', $order->payment_status);
        $this->assertSame('cs_test_abc', $order->payment_reference);
    }

    /** AC7.1.2 */
    public function test_a_c7_1_2_webhook_marks_order_paid(): void
    {
        $order = $this->makeOrder('awaiting', 'cs_test_123');

        $payload = json_encode([
            'id' => 'evt_1',
            'type' => 'checkout.session.completed',
            'data' => ['object' => ['id' => 'cs_test_123']],
        ]);

        $this->call('POST', '/stripe/webhook', [], [], [], ['HTTP_STRIPE_SIGNATURE' => $this->sign($payload)], $payload)
            ->assertOk();

        $this->assertSame('paid', $order->fresh()->payment_status);
    }

    /** AC7.1.3 */
    public function test_a_c7_1_3_pickup_is_the_default(): void
    {
        $token = $this->startCheckout();

        $this->post('/checkout', [
            'name' => 'Test User', 'phone' => '0501234567', 'pickup_slot_id' => $this->slotId(),
            'consent' => '1', 'token' => $token,
        ])->assertRedirect(route('orders.show', Order::first()->reference));

        $order = Order::first();
        $this->assertSame('pickup', $order->payment_method);
        $this->assertSame('unpaid', $order->payment_status);
    }

    /** AC7.2.1 */
    public function test_a_c7_2_1_webhook_invalid_signature_is_rejected(): void
    {
        $order = $this->makeOrder('awaiting', 'cs_test_123');

        $payload = json_encode([
            'id' => 'evt_1',
            'type' => 'checkout.session.completed',
            'data' => ['object' => ['id' => 'cs_test_123']],
        ]);

        $this->call('POST', '/stripe/webhook', [], [], [], ['HTTP_STRIPE_SIGNATURE' => 't=1,v1=deadbeef'], $payload)
            ->assertStatus(400);

        $this->assertSame('awaiting', $order->fresh()->payment_status);
    }

    /** AC7.2.2 */
    public function test_a_c7_2_2_no_card_data_columns(): void
    {
        foreach (Schema::getColumnListing('orders') as $column) {
            $this->assertStringNotContainsStringIgnoringCase('card', $column);
        }
    }

    /** AC7.3.1 */
    public function test_a_c7_3_1_confirmation_shows_payment_status(): void
    {
        $order = $this->makeOrder('paid', 'cs_test_123');

        $this->get('/orders/'.$order->reference)
            ->assertOk()
            ->assertSee(__('messages.payment_paid'));
    }
}

class FakePaymentGateway implements PaymentGateway
{
    public function __construct(private string $url) {}

    public function createCheckoutSession(Order $order): string
    {
        $order->update(['payment_reference' => 'cs_test_abc']);

        return $this->url;
    }
}
