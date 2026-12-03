<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('customer_id')
                ->nullable()
                ->after('id')
                ->constrained('customers')
                ->nullOnDelete();
        });

        // Backfill existing guest orders by matching the normalized phone number.
        DB::table('orders')
            ->whereNull('customer_id')
            ->orderBy('id')
            ->chunkById(500, function ($orders) {
                foreach ($orders as $order) {
                    $customer = DB::table('customers')
                        ->where('phone', $order->customer_phone)
                        ->value('id');

                    if ($customer) {
                        DB::table('orders')
                            ->where('id', $order->id)
                            ->update(['customer_id' => $customer]);
                    }
                }
            });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('customer_id');
        });
    }
};
