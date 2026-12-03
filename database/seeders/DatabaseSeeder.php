<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\Category;
use App\Models\Customer;
use App\Models\DiscountCode;
use App\Models\PickupLocation;
use App\Models\PickupSlot;
use App\Models\Producer;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = config('services.admin_password');
        if (! $adminPassword && app()->environment('production')) {
            throw new \RuntimeException('ADMIN_PASSWORD environment variable must be set in production');
        }
        $adminPassword ??= 'password'; // Only for local/dev

        User::updateOrCreate(
            ['email' => 'admin@liwalocalbasket.ae'],
            ['name' => 'Admin', 'password' => Hash::make($adminPassword)],
        );

        $categories = [
            ['name_en' => 'Dates', 'name_ar' => 'التمور', 'slug' => 'dates', 'sort_order' => 1],
            ['name_en' => 'Honey', 'name_ar' => 'العسل', 'slug' => 'honey', 'sort_order' => 2],
            ['name_en' => 'Dairy', 'name_ar' => 'الألبان', 'slug' => 'dairy', 'sort_order' => 3],
            ['name_en' => 'Crafts', 'name_ar' => 'الحرف', 'slug' => 'crafts', 'sort_order' => 4],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }

        $producers = [
            [
                'name_en' => 'Al Dhafra Date Farm',
                'name_ar' => 'مزرعة الظفرة للتمور',
                'contact_name' => 'Rashid',
                'phone' => '+971501234001',
                'email' => 'dates@example.ae',
                'license_ref' => 'ADH-2026-001',
                'partnership_proof_path' => 'docs/partnership-proof/ADH-2026-001-proof.md',
                'is_active' => true,
            ],
            [
                'name_en' => 'Liwa Honey Cooperative',
                'name_ar' => 'تعاونية ليوا للعسل',
                'contact_name' => 'Mona',
                'phone' => '+971501234002',
                'email' => 'honey@example.ae',
                'license_ref' => 'ADH-2026-002',
                'partnership_proof_path' => 'docs/partnership-proof/ADH-2026-002-proof.md',
                'is_active' => true,
            ],
            [
                'name_en' => 'Al Gharbia Dairy & Crafts',
                'name_ar' => 'ألبان وحرف الغربية',
                'contact_name' => 'Saeed',
                'phone' => '+971501234003',
                'email' => 'dairy@example.ae',
                'license_ref' => 'ADH-2026-003',
                'is_active' => true,
            ],
        ];

        $producerIds = [];
        foreach ($producers as $producer) {
            $record = Producer::updateOrCreate(
                ['license_ref' => $producer['license_ref']],
                $producer,
            );
            $producerIds[$producer['license_ref']] = $record->id;
        }

        $products = [
            ['producer' => 'ADH-2026-001', 'category' => 'dates', 'name_en' => 'Premium Medjool Dates', 'name_ar' => 'تمر مجدول فاخر', 'description_en' => 'Shelf-stable premium dates, 1kg box.', 'description_ar' => 'تمر فاخر صالح للتخزين، صندوق 1 كجم.', 'price_aed' => 45.00, 'unit' => '1 kg box', 'stock_status' => 'available'],
            ['producer' => 'ADH-2026-001', 'category' => 'dates', 'name_en' => 'Date Halwa', 'name_ar' => 'حلاوة التمر', 'description_en' => 'Traditional date halwa, 500g.', 'description_ar' => 'حلاوة تمر تقليدية، 500 جرام.', 'price_aed' => 22.00, 'unit' => '500 g', 'stock_status' => 'limited'],
            ['producer' => 'ADH-2026-002', 'category' => 'honey', 'name_en' => 'Sidr Honey', 'name_ar' => 'عسل السدر', 'description_en' => 'Raw sidr honey, 500g jar.', 'description_ar' => 'عسل سدر خام، جرة 500 جرام.', 'price_aed' => 60.00, 'unit' => '500 g jar', 'stock_status' => 'available'],
            ['producer' => 'ADH-2026-002', 'category' => 'honey', 'name_en' => 'Wildflower Honey', 'name_ar' => 'عسل الزهور البرية', 'description_en' => 'Wildflower honey, 350g jar.', 'description_ar' => 'عسل زهور برية، جرة 350 جرام.', 'price_aed' => 38.00, 'unit' => '350 g jar', 'stock_status' => 'available'],
            ['producer' => 'ADH-2026-003', 'category' => 'dairy', 'name_en' => 'Labneh', 'name_ar' => 'لبنة', 'description_en' => 'Strained labneh, 400g.', 'description_ar' => 'لبنة مصفاة، 400 جرام.', 'price_aed' => 18.00, 'unit' => '400 g', 'stock_status' => 'sold_out'],
            ['producer' => 'ADH-2026-003', 'category' => 'dairy', 'name_en' => 'Ghee', 'name_ar' => 'سمن', 'description_en' => 'Pure ghee, 500g jar.', 'description_ar' => 'سمن نقي، جرة 500 جرام.', 'price_aed' => 32.00, 'unit' => '500 g jar', 'stock_status' => 'available'],
            ['producer' => 'ADH-2026-003', 'category' => 'crafts', 'name_en' => 'Palm Weaving Basket', 'name_ar' => 'سلة سعف', 'description_en' => 'Handwoven palm-leaf basket.', 'description_ar' => 'سلة منسوجة يدوياً من سعف النخيل.', 'price_aed' => 55.00, 'unit' => 'piece', 'stock_status' => 'limited'],
            ['producer' => 'ADH-2026-001', 'category' => 'dates', 'name_en' => 'Date Syrup', 'name_ar' => 'دبس التمر', 'description_en' => 'Date molasses, 400g bottle.', 'description_ar' => 'دبس تمر، زجاجة 400 جرام.', 'price_aed' => 25.00, 'unit' => '400 g bottle', 'stock_status' => 'available'],
        ];

        $categoryIds = Category::pluck('id', 'slug');

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['name_en' => $product['name_en'], 'producer_id' => $producerIds[$product['producer']]],
                [
                    'producer_id' => $producerIds[$product['producer']],
                    'category_id' => $categoryIds[$product['category']],
                    'name_en' => $product['name_en'],
                    'name_ar' => $product['name_ar'],
                    'description_en' => $product['description_en'],
                    'description_ar' => $product['description_ar'],
                    'price_aed' => $product['price_aed'],
                    'unit' => $product['unit'],
                    'stock_status' => $product['stock_status'],
                    'is_active' => true,
                ],
            );
        }

        $locations = [
            ['name_en' => 'Liwa Festival Main Gate', 'name_ar' => 'البوابة الرئيسية لمهرجان ليوا', 'address' => 'Liwa Festival Grounds, Gate 1', 'qr_slug' => 'liwa-gate', 'is_active' => true],
            ['name_en' => 'Al Dhafra Community Center', 'name_ar' => 'مركز الظفرة المجتمعي', 'address' => 'Al Dhafra, Community Center Hall', 'qr_slug' => 'community-center', 'is_active' => true],
        ];

        $locationIds = [];
        foreach ($locations as $location) {
            $record = PickupLocation::updateOrCreate(['qr_slug' => $location['qr_slug']], $location);
            $locationIds[$location['qr_slug']] = $record->id;
        }

        $slots = [
            ['location' => 'liwa-gate', 'date' => '2026-12-11', 'start_time' => '10:00', 'end_time' => '13:00', 'capacity' => 50, 'is_closed' => false],
            ['location' => 'liwa-gate', 'date' => '2026-12-11', 'start_time' => '15:00', 'end_time' => '18:00', 'capacity' => 50, 'is_closed' => false],
            ['location' => 'liwa-gate', 'date' => '2026-12-12', 'start_time' => '10:00', 'end_time' => '13:00', 'capacity' => 50, 'is_closed' => false],
            ['location' => 'community-center', 'date' => '2026-12-12', 'start_time' => '15:00', 'end_time' => '18:00', 'capacity' => 30, 'is_closed' => false],
            ['location' => 'community-center', 'date' => '2026-12-13', 'start_time' => '10:00', 'end_time' => '13:00', 'capacity' => 30, 'is_closed' => true],
            ['location' => 'liwa-gate', 'date' => '2026-12-13', 'start_time' => '15:00', 'end_time' => '18:00', 'capacity' => 50, 'is_closed' => true],
        ];

        foreach ($slots as $slot) {
            PickupSlot::updateOrCreate(
                [
                    'pickup_location_id' => $locationIds[$slot['location']],
                    'date' => $slot['date'],
                    'start_time' => $slot['start_time'],
                ],
                [
                    'pickup_location_id' => $locationIds[$slot['location']],
                    'date' => $slot['date'],
                    'start_time' => $slot['start_time'],
                    'end_time' => $slot['end_time'],
                    'capacity' => $slot['capacity'],
                    'is_closed' => $slot['is_closed'],
                ],
            );
        }

        Campaign::updateOrCreate(
            ['slug' => 'post-festival-reorder'],
            [
                'name' => 'Post-Festival Reorder',
                'message_template' => 'Thank you for visiting Liwa Local Basket! Order your favourites again: {link}',
                'audience_type' => 'all',
                'audience_filter' => null,
                'slug' => 'post-festival-reorder',
            ],
        );

        $this->command?->info('Seeded demo catalog, pickup slots, and campaign.');

        $medjool = Product::where('name_en', 'Premium Medjool Dates')->first();
        if ($medjool) {
            $variants = [
                ['name_en' => '500 g box', 'name_ar' => 'صندوق 500 جرام', 'price_aed' => 25.00, 'sort_order' => 1],
                ['name_en' => '1 kg box', 'name_ar' => 'صندوق 1 كجم', 'price_aed' => 45.00, 'sort_order' => 2],
                ['name_en' => '2 kg box', 'name_ar' => 'صندوق 2 كجم', 'price_aed' => 85.00, 'sort_order' => 3],
            ];

            foreach ($variants as $variant) {
                ProductVariant::updateOrCreate(
                    ['product_id' => $medjool->id, 'name_en' => $variant['name_en']],
                    [
                        'product_id' => $medjool->id,
                        'name_en' => $variant['name_en'],
                        'name_ar' => $variant['name_ar'],
                        'price_aed' => $variant['price_aed'],
                        'stock_status' => 'available',
                        'sort_order' => $variant['sort_order'],
                        'is_active' => true,
                    ],
                );
            }
        }

        DiscountCode::updateOrCreate(
            ['code' => 'SALE25'],
            [
                'code' => 'SALE25',
                'type' => 'percent',
                'value' => 25,
                'min_total_aed' => 0,
                'is_active' => true,
            ],
        );

        $testimonials = [
            ['author_name' => 'Ahmed Al Mansoori', 'author_title' => 'Local resident', 'content_en' => 'Fresh dates and beautiful packaging. Perfect for gifts.', 'content_ar' => 'تمر طازج وتغليف جميل. مثالي للإهداء.', 'rating' => 5, 'sort_order' => 1],
            ['author_name' => 'Mona Khalifa', 'author_title' => 'Festival visitor', 'content_en' => 'Easy to order and the pickup was quick at the gate.', 'content_ar' => 'سهل الطلب والاستلام كان سريعاً عند البوابة.', 'rating' => 5, 'sort_order' => 2],
            ['author_name' => 'Saeed Al Hamdani', 'author_title' => 'Chef', 'content_en' => 'The date syrup and tahina are now staples in my kitchen.', 'content_ar' => 'دبس التمر والطحينة أصبحا أساسيين في مطبخي.', 'rating' => 5, 'sort_order' => 3],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::updateOrCreate(
                ['author_name' => $testimonial['author_name']],
                $testimonial,
            );
        }

        $this->command?->info('Seeded variants, discount code, and testimonials.');

        Customer::updateOrCreate(
            ['phone' => '+971500001234'],
            [
                'name' => 'Demo Customer',
                'email' => 'customer@liwalocalbasket.ae',
                'phone' => '+971500001234',
                'password' => Hash::make('password'),
            ],
        );

        $this->command?->info('Seeded demo customer account.');
    }
}
