<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Pennant\Feature;

class PennantServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Feature::define('stripe_payments', fn () => config('services.stripe.secret') !== null);

        Feature::define('reorder_campaigns', fn () => true);

        Feature::define('customer_notifications', fn () => false);

        Feature::define('producer_portal', fn () => false);

        Feature::define('inventory_tracking', fn () => false);

        Feature::define('discount_codes', fn () => false);
    }
}
