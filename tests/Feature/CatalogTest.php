<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Producer;
use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /** AC1.1.1 */
    public function test_a_c1_1_1_catalog_shows_only_active(): void
    {
        $inactiveProducer = Producer::create([
            'name_en' => 'Hidden Farm', 'name_ar' => 'مزرعة مخفية', 'contact_name' => 'X',
            'phone' => '+971500000009', 'email' => 'hidden@example.ae', 'license_ref' => 'ADH-2026-999',
            'is_active' => false,
        ]);
        Product::create([
            'producer_id' => $inactiveProducer->id,
            'category_id' => Category::first()->id,
            'name_en' => 'Hidden Dates', 'name_ar' => 'تمر مخفي', 'price_aed' => 10, 'unit' => 'box',
            'stock_status' => 'available', 'is_active' => true,
        ]);

        $this->get('/catalog')
            ->assertOk()
            ->assertSee('Premium Medjool Dates')
            ->assertDontSee('Hidden Dates');
    }

    /** AC1.1.2 */
    public function test_a_c1_1_2_catalog_filters_by_producer(): void
    {
        $honey = Producer::where('name_en', 'Liwa Honey Cooperative')->first();

        $this->get('/catalog?producer='.$honey->id)
            ->assertOk()
            ->assertSee('Sidr Honey')
            ->assertDontSee('Premium Medjool Dates');
    }

    /** AC1.1.3 */
    public function test_a_c1_1_3_catalog_filters_by_category(): void
    {
        $this->get('/catalog?category=honey')
            ->assertOk()
            ->assertSee('Sidr Honey')
            ->assertDontSee('Premium Medjool Dates');
    }

    /** AC1.2.1 */
    public function test_a_c1_2_1_catalog_lists_product_fields(): void
    {
        $this->get('/catalog')
            ->assertOk()
            ->assertSee('Premium Medjool Dates')
            ->assertSee('AED 45.00')
            ->assertSee('1 kg box')
            ->assertSee('Al Dhafra Date Farm')
            ->assertSee('Available');
    }

    /** AC1.2.2 */
    public function test_a_c1_2_2_catalog_is_mobile_friendly(): void
    {
        $this->get('/catalog')
            ->assertOk()
            ->assertSee('width=device-width', false)
            ->assertSee('sm:grid-cols-2', false);
    }

    /** AC1.2.3 */
    public function test_a_c1_2_3_home_shows_landing_cta(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Shop local Al Dhafra produce')
            ->assertSee(route('catalog'), false);
    }

    /** AC1.3.1 */
    public function test_a_c1_3_1_arabic_locale_is_rtl(): void
    {
        session(['locale' => 'ar']);

        $this->get('/catalog')
            ->assertOk()
            ->assertSee('dir="rtl"', false)
            ->assertSee('الكتالوج');
    }

    /** AC1.3.2 */
    public function test_a_c1_3_2_english_locale_is_ltr(): void
    {
        session(['locale' => 'en']);

        $this->get('/catalog')
            ->assertOk()
            ->assertSee('dir="ltr"', false)
            ->assertSee('Catalog');
    }

    /** S1.1 */
    public function test_s1_1_inactive_producer_not_exposed(): void
    {
        $inactive = Producer::create([
            'name_en' => 'Hidden Farm', 'name_ar' => 'مزرعة مخفية', 'contact_name' => 'X',
            'phone' => '+971500000008', 'email' => 'hidden2@example.ae', 'license_ref' => 'ADH-2026-998',
            'is_active' => false,
        ]);

        $this->get('/catalog/'.$inactive->id)->assertNotFound();
    }

    /** S1.2 */
    public function test_s1_2_filter_rejects_invalid_input(): void
    {
        $this->get('/catalog?producer=not-an-int')->assertRedirect();
    }
}
