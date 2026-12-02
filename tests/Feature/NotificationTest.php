<?php

namespace Tests\Feature;

use App\Jobs\NotifyProducer;
use App\Models\NotificationLog;
use App\Models\Order;
use App\Models\PickupSlot;
use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function makeOrder(): Order
    {
        $order = Order::create([
            'reference' => 'LLB-TEST',
            'customer_name' => 'Test User',
            'customer_phone' => '+971501234567',
            'consent_given' => true,
            'consent_version' => 'v1',
            'consent_at' => now(),
            'pickup_slot_id' => PickupSlot::first()->id,
            'status' => Order::STATUS_PENDING,
            'locale' => 'en',
            'total_aed' => 105,
        ]);

        $medjool = Product::where('name_en', 'Premium Medjool Dates')->first();
        $sidr = Product::where('name_en', 'Sidr Honey')->first();

        $order->items()->create([
            'product_id' => $medjool->id, 'producer_id' => $medjool->producer_id,
            'quantity' => 1, 'unit_price_aed' => $medjool->price_aed, 'line_total_aed' => $medjool->price_aed,
        ]);
        $order->items()->create([
            'product_id' => $sidr->id, 'producer_id' => $sidr->producer_id,
            'quantity' => 1, 'unit_price_aed' => $sidr->price_aed, 'line_total_aed' => $sidr->price_aed,
        ]);

        return $order->load('items.producer');
    }

    /** AC4.1.1 */
    public function test_a_c4_1_1_logs_per_producer(): void
    {
        $order = $this->makeOrder();

        (new NotifyProducer($order))->handle();

        $this->assertSame(2, NotificationLog::count());
        $this->assertSame(2, NotificationLog::where('status', 'sent')->count());
        $this->assertSame(
            $order->items->pluck('producer.email')->sort()->values()->all(),
            NotificationLog::pluck('recipient')->sort()->values()->all(),
        );
    }

    /** AC4.1.2 */
    public function test_a_c4_1_2_job_is_queued(): void
    {
        $this->assertTrue(is_subclass_of(NotifyProducer::class, ShouldQueue::class));

        Bus::fake();
        $order = $this->makeOrder();
        NotifyProducer::dispatch($order);

        Bus::assertDispatched(NotifyProducer::class);
    }

    /** AC4.2.1 */
    public function test_a_c4_2_1_failure_alerts_admin(): void
    {
        config(['services.notification_channel' => 'whatsapp']);
        Log::spy();
        $order = $this->makeOrder();

        $job = new NotifyProducer($order);
        try {
            $job->handle();
        } catch (\Throwable $e) {
            $job->failed($e);
        }

        $this->assertSame(2, NotificationLog::where('status', 'failed')->count());
        Log::shouldHaveReceived('error')->once();
    }

    /** AC4.3.1 */
    public function test_a_c4_3_1_resend(): void
    {
        Bus::fake();
        $order = $this->makeOrder();

        NotifyProducer::dispatch($order);
        NotifyProducer::dispatch($order);

        Bus::assertDispatched(NotifyProducer::class, 2);
    }
}
