<?php

namespace Tests\Feature;

use App\Actions\AnonymizeOrder;
use App\Actions\PlaceOrder;
use App\Filament\Exports\OrderExporter;
use App\Filament\Widgets\DashboardStatsWidget;
use App\Models\Order;
use App\Models\PickupSlot;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Filament\Actions\Exports\Exporter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PrivacyEvidenceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function makeOrder(string $name = 'Real Name', string $phone = '+971501234567'): Order
    {
        return Order::create([
            'reference' => 'LLB-'.rand(1000, 9999),
            'customer_name' => $name,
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

    private function columnState(Order $order, string $name): mixed
    {
        $exporter = (new \ReflectionClass(OrderExporter::class))->newInstanceWithoutConstructor();
        $record = new \ReflectionProperty(Exporter::class, 'record');
        $record->setAccessible(true);
        $record->setValue($exporter, $order);

        $column = collect(OrderExporter::getColumns())->firstOrFail(fn ($c) => $c->getName() === $name);

        return $column->exporter($exporter)->getState();
    }

    /** AC6.1.1 */
    public function test_a_c6_1_1_anonymize_order(): void
    {
        $order = $this->makeOrder();

        app(AnonymizeOrder::class)->execute($order);

        $order->refresh();
        $this->assertSame('[anonymized]', $order->customer_name);
        $this->assertSame('[anonymized]', $order->customer_phone);
        $this->assertNotNull($order->anonymized_at);
    }

    /** AC6.1.2 */
    public function test_a_c6_1_2_export_anonymized_order(): void
    {
        $order = $this->makeOrder();
        app(AnonymizeOrder::class)->execute($order);

        $this->assertSame('[anonymized]', $this->columnState($order, 'customer_name'));
        $this->assertSame('[anonymized]', $this->columnState($order, 'customer_phone'));
    }

    /** AC6.1.3 */
    public function test_a_c6_1_3_consent_versioned(): void
    {
        $order = app(PlaceOrder::class)->execute([
            'name' => 'Test User',
            'phone' => '0501234567',
            'pickup_slot_id' => PickupSlot::where('is_closed', false)->first()->id,
            'consent' => true,
            'locale' => 'en',
        ], [Product::where('name_en', 'Premium Medjool Dates')->first()->id => 1]);

        $this->assertTrue($order->consent_given);
        $this->assertSame('v1', $order->consent_version);
        $this->assertNotNull($order->consent_at);
    }

    /** AC6.2.1 */
    public function test_a_c6_2_1_dashboard_counts(): void
    {
        $admin = User::where('email', 'admin@liwalocalbasket.ae')->first();

        $this->actingAs($admin)->get('/admin')->assertOk();

        $stats = (new \ReflectionMethod(DashboardStatsWidget::class, 'getStats'))
            ->invoke(new DashboardStatsWidget);
        $labels = array_map(fn ($stat) => $stat->getLabel(), $stats);

        foreach (['Orders today', 'Pending orders', 'Total AED value', 'Active producers', 'Failed notifications'] as $label) {
            $this->assertContains($label, $labels);
        }
    }

    /** AC6.3.1 */
    public function test_a_c6_3_1_go_live_docs_exist(): void
    {
        $this->assertFileExists(base_path('docs/Go_live_checklist.md'));
        $this->assertFileExists(base_path('docs/Operations.md'));
    }

    /** AC6.3.2 */
    public function test_a_c6_3_2_changelog_has_version(): void
    {
        $this->assertStringContainsString('v1.0.0', (string) file_get_contents(base_path('CHANGELOG.md')));
    }

    /** S6.1 */
    public function test_s6_1_export_has_no_real_pii(): void
    {
        $order = $this->makeOrder('Jane Citizen', '+971529998888');
        app(AnonymizeOrder::class)->execute($order);

        $exported = [$this->columnState($order, 'customer_name'), $this->columnState($order, 'customer_phone')];

        $this->assertNotContains('Jane Citizen', $exported);
        $this->assertNotContains('+971529998888', $exported);
    }

    /** S6.2 */
    public function test_s6_2_no_card_data_columns(): void
    {
        $columns = Schema::getColumnListing('orders');

        foreach ($columns as $column) {
            $this->assertStringNotContainsStringIgnoringCase('card', $column);
        }
    }
}
