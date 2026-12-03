<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // SQLite stores enum columns as TEXT; inserting 'failed' works even
        // without altering the column definition. This migration documents
        // the intent and is a no-op on SQLite.
        if (DB::connection()->getDriverName() !== 'sqlite') {
            Schema::table('campaign_events', function (Blueprint $table) {
                $table->enum('event_type', ['sent', 'click', 'order', 'failed'])->change();
            });
        }
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() !== 'sqlite') {
            Schema::table('campaign_events', function (Blueprint $table) {
                $table->enum('event_type', ['sent', 'click', 'order'])->change();
            });
        }
    }
};
