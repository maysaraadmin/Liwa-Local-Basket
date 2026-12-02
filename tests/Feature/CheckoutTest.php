<?php

namespace Tests\Feature;

use App\Actions\PlaceOrder;
use App\Models\Order;
use App\Models\PickupSlot;
use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function slotId(): int
    {
        return PickupSlot::where('is_closed', false)->first()->id;
    }

    private function productId(string $name): int
    {
        return Product::where('name_en', $name)->first()->id;
    }

    private function startCheckout(): string
    {
        $this->post('/basket', ['product_id' => $this->productId('Premium Medjool Dates'), 'quantity' => 1]);
        $this->get('/checkout')->assertOk();

        return session('checkout_token');
    }

    /** AC2.1.1 */
    public function test_a_c2_1_1_add_to_basket(): void
    {
        $this->post('/basket', ['product_id' => $this->productId('Sidr Honey'), 'quantity' => 2])
            ->assertRedirect(route('basket'));

        $this->get('/basket')->assertOk()->assertSee('Sidr Honey');
    }

    /** AC2.1.2 */
    public function test_a_c2_1_2_basket_total(): void
    {
        $this->post('/basket', ['product_id' => $this->productId('Premium Medjool Dates'), 'quantity' => 1]);
        $this->post('/basket', ['product_id' => $this->productId('Sidr Honey'), 'quantity' => 2]);

        $this->get('/basket')->assertOk()->assertSee('AED 165.00');
    }

    /** AC2.1.3 */
    public function test_a_c2_1_3_prevent_empty_and_zero_qty(): void
    {
        $this->post('/basket', ['product_id' => $this->productId('Sidr Honey'), 'quantity' => 1]);
        $this->patch('/basket/'.$this->productId('Sidr Honey'), ['quantity' => 0]);

        $this->get('/basket')->assertOk()->assertSee('Your basket is empty');
        $this->get('/checkout')->assertRedirect(route('basket'));
    }

    /** AC2.2.1 */
    public function test_a_c2_2_1_consent_required(): void
    {
        $token = $this->startCheckout();

        $this->post('/checkout', [
            'name' => 'Test', 'phone' => '0501234567', 'pickup_slot_id' => $this->slotId(),
            'token' => $token,
        ])->assertSessionHasErrors('consent');

        $this->assertSame(0, Order::count());
    }

    /** AC2.2.2 */
    public function test_a_c2_2_2_phone_validation(): void
    {
        $action = app(PlaceOrder::class);
        $this->assertNull($action->normalizePhone('12345'));
        $this->assertSame('+971501234567', $action->normalizePhone('0501234567'));
        $this->assertSame('+971501234567', $action->normalizePhone('+971501234567'));
    }

    /** AC2.3.1 */
    public function test_a_c2_3_1_order_created(): void
    {
        $token = $this->startCheckout();

        $this->post('/checkout', [
            'name' => 'Test User', 'phone' => '0501234567', 'pickup_slot_id' => $this->slotId(),
            'notes' => 'hi', 'consent' => '1', 'token' => $token, 'src' => 'liwa-gate',
        ])->assertRedirect();

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertSame('pending', $order->status);
        $this->assertSame('+971501234567', $order->customer_phone);
        $this->assertSame('liwa-gate', $order->source_qr_slug);
        $this->assertSame(45.0, (float) $order->total_aed);
        $this->assertCount(1, $order->items);
    }

    /** AC2.3.2 */
    public function test_a_c2_3_2_idempotency(): void
    {
        $token = $this->startCheckout();

        $payload = [
            'name' => 'Test User', 'phone' => '0501234567', 'pickup_slot_id' => $this->slotId(),
            'consent' => '1', 'token' => $token,
        ];

        $this->post('/checkout', $payload);
        $this->post('/checkout', $payload);

        $this->assertSame(1, Order::count());
    }

    /** AC2.3.3 */
    public function test_a_c2_3_3_confirmation(): void
    {
        $token = $this->startCheckout();
        $this->post('/checkout', [
            'name' => 'Test User', 'phone' => '0501234567', 'pickup_slot_id' => $this->slotId(),
            'consent' => '1', 'token' => $token,
        ]);

        $order = Order::first();
        $this->get('/orders/'.$order->reference)->assertOk()->assertSee($order->reference);
    }

    /** S2.1 */
    public function test_s2_1_total_not_trusted(): void
    {
        $token = $this->startCheckout();

        $this->post('/checkout', [
            'name' => 'Test User', 'phone' => '0501234567', 'pickup_slot_id' => $this->slotId(),
            'consent' => '1', 'token' => $token, 'total' => 1, 'price' => 1,
        ]);

        $this->assertSame(45.0, (float) Order::first()->total_aed);
    }

    /** S2.2 */
    public function test_s2_2_consent_bypass(): void
    {
        $token = $this->startCheckout();

        $this->post('/checkout', [
            'name' => 'Test User', 'phone' => '0501234567', 'pickup_slot_id' => $this->slotId(),
            'consent' => '0', 'token' => $token,
        ])->assertSessionHasErrors('consent');

        $this->assertSame(0, Order::count());
    }

    /** S2.3 */
    public function test_s2_3_no_listing(): void
    {
        $this->get('/orders')->assertNotFound();
        $this->get('/orders/LLB-9999')->assertNotFound();
    }
}
