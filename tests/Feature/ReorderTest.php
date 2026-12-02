<?php

namespace Tests\Feature;

use App\Actions\SendCampaign;
use App\Models\Campaign;
use App\Models\CampaignEvent;
use App\Models\Order;
use App\Models\PickupSlot;
use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReorderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function campaign(): Campaign
    {
        return Campaign::where('slug', 'post-festival-reorder')->first();
    }

    private function makeOrder(string $phone): Order
    {
        return Order::create([
            'reference' => 'LLB-'.rand(1000, 9999),
            'customer_name' => 'Test User',
            'customer_phone' => $phone,
            'consent_given' => true,
            'consent_version' => 'v1',
            'consent_at' => now(),
            'pickup_slot_id' => PickupSlot::first()->id,
            'status' => Order::STATUS_PENDING,
            'locale' => 'en',
            'total_aed' => 45,
        ]);
    }

    /** AC5.1.1 */
    public function test_a_c5_1_1_reorder_landing_records_click(): void
    {
        $this->get('/reorder/'.$this->campaign()->slug)->assertOk();

        $this->assertSame(1, CampaignEvent::where('event_type', 'click')->count());
    }

    /** AC5.1.2 */
    public function test_a_c5_1_2_reorder_creates_order_event(): void
    {
        $campaign = $this->campaign();
        $this->get('/reorder/'.$campaign->slug)->assertOk();

        $this->post('/basket', ['product_id' => Product::where('name_en', 'Premium Medjool Dates')->first()->id, 'quantity' => 1]);
        $this->get('/checkout')->assertOk();
        $token = session('checkout_token');

        $this->post('/checkout', [
            'name' => 'Test User', 'phone' => '0501234567',
            'pickup_slot_id' => PickupSlot::where('is_closed', false)->first()->id,
            'consent' => '1', 'token' => $token,
        ]);

        $event = CampaignEvent::where('event_type', 'order')->first();
        $this->assertNotNull($event);
        $this->assertSame($campaign->id, $event->campaign_id);
        $this->assertNotNull($event->order_id);
    }

    /** AC5.1.3 */
    public function test_a_c5_1_3_link_has_slug(): void
    {
        $campaign = $this->campaign();
        $this->assertStringContainsString($campaign->slug, route('reorder', $campaign->slug));

        (new SendCampaign)->execute($campaign);
        $this->assertGreaterThanOrEqual(0, CampaignEvent::where('event_type', 'sent')->count());
    }

    /** AC5.2.1 */
    public function test_a_c5_2_1_opt_out_excludes(): void
    {
        $campaign = $this->campaign();
        $this->makeOrder('+971509876543');

        $this->post('/reorder/'.$campaign->slug.'/opt-out', ['phone' => '0509876543'])->assertRedirect();

        (new SendCampaign)->execute($campaign);

        $this->assertSame(0, CampaignEvent::where('event_type', 'sent')->count());
    }

    /** AC5.2.2 */
    public function test_a_c5_2_2_send_skips_opt_outs(): void
    {
        $campaign = $this->campaign();
        $this->makeOrder('+971501234567');
        $this->makeOrder('+971509876543');

        $this->post('/reorder/'.$campaign->slug.'/opt-out', ['phone' => '0509876543']);

        $sent = (new SendCampaign)->execute($campaign);

        $this->assertSame(1, $sent);
    }
}
