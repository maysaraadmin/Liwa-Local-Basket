<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->index('reference', 'orders_reference_idx');
            $table->index('payment_reference', 'orders_payment_ref_idx');
            $table->index(['status', 'created_at'], 'orders_status_created_idx');
            $table->index(['customer_phone', 'anonymized_at'], 'orders_phone_anon_idx');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('orders_reference_idx');
            $table->dropIndex('orders_payment_ref_idx');
            $table->dropIndex('orders_status_created_idx');
            $table->dropIndex('orders_phone_anon_idx');
        });
    }
};
