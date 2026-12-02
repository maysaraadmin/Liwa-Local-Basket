<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->index(['producer_id', 'is_active'], 'products_producer_active_idx');
            $table->index(['category_id', 'is_active'], 'products_category_active_idx');
            $table->index(['is_active', 'name_en'], 'products_active_name_idx');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('products_producer_active_idx');
            $table->dropIndex('products_category_active_idx');
            $table->dropIndex('products_active_name_idx');
        });
    }
};
