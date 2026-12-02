<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->boolean('consent_given')->default(false);
            $table->string('consent_version');
            $table->timestamp('consent_at')->nullable();
            $table->foreignId('pickup_slot_id')->constrained()->restrictOnDelete();
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'confirmed', 'ready', 'fulfilled', 'cancelled'])->default('pending');
            $table->string('locale', 5)->default('en');
            $table->string('source_qr_slug')->nullable();
            $table->decimal('total_aed', 8, 2)->default(0);
            $table->timestamp('anonymized_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
