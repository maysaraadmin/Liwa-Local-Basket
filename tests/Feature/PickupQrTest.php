<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\PickupLocation;
use App\Models\PickupSlot;
use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PickupQrTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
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

    /** AC3.1.1 */
    public function test_a_c3_1_1_qr_redirect_records_source(): void
    {
        $this->get('/qr/liwa-gate')->assertRedirect(route('catalog'));
        $this->assertSame('liwa-gate', session('source_qr_slug'));
    }

    /** AC3.1.2 */
    public function test_a_c3_1_2_invalid_qr(): void
    {
        $this->get('/qr/bad slug!')->assertRedirect(route('catalog'));
        $this->assertNull(session('source_qr_slug'));
    }

    /** AC3.2.1 */
    public function test_a_c3_2_1_closed_slot_not_selectable(): void
    {
        $loc = PickupLocation::create([
            'name_en' => 'Closed Loc', 'name_ar' => 'مغلق', 'address' => 'Nowhere', 'qr_slug' => 'closed-loc', 'is_active' => true,
        ]);
        PickupSlot::create([
            'pickup_location_id' => $loc->id, 'date' => '2026-12-20', 'start_time' => '10:00', 'end_time' => '11:00', 'capacity' => 10, 'is_closed' => true,
        ]);

        $this->startCheckout();
        $this->get('/checkout')->assertOk()->assertDontSee('Closed Loc');
    }

    /** AC3.2.2 */
    public function test_a_c3_2_2_full_slot_not_selectable(): void
    {
        $loc = PickupLocation::create([
            'name_en' => 'Full Loc', 'name_ar' => 'ممتلئ', 'address' => 'Somewhere', 'qr_slug' => 'full-loc', 'is_active' => true,
        ]);
        PickupSlot::create([
            'pickup_location_id' => $loc->id, 'date' => '2026-12-20', 'start_time' => '12:00', 'end_time' => '13:00', 'capacity' => 0, 'is_closed' => false,
        ]);

        $this->startCheckout();
        $this->get('/checkout')->assertOk()->assertDontSee('Full Loc');
    }

    /** AC3.2.3 */
    public function test_a_c3_2_3_one_slot_required(): void
    {
        $token = $this->startCheckout();

        $this->post('/checkout', [
            'name' => 'Test User', 'phone' => '0501234567', 'consent' => '1', 'token' => $token,
        ])->assertSessionHasErrors('pickup_slot_id');
    }

    /** AC3.3.1 */
    public function test_a_c3_3_1_confirmation_shows_pickup(): void
    {
        $token = $this->startCheckout();
        $this->post('/checkout', [
            'name' => 'Test User', 'phone' => '0501234567',
            'pickup_slot_id' => PickupSlot::where('is_closed', false)->first()->id,
            'consent' => '1', 'token' => $token,
        ]);

        $order = Order::first();
        $this->get('/orders/'.$order->reference)
            ->assertOk()
            ->assertSee($order->reference)
            ->assertSee($order->slot->location->name_en)
            ->assertSee($order->slot->location->address);
    }

    /** S3.1 */
    public function test_s3_1_qr_no_open_redirect(): void
    {
        $this->get('/qr/javascript:alert(1)')->assertRedirect(route('catalog'));
    }
}
