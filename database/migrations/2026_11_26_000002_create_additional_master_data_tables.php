<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();       // e.g. 'Booking', 'Di Workshop', etc.
            $table->string('name', 80);                 // Label tampil di UI
            $table->unsignedTinyInteger('step')->default(1); // 1-7, 0 for cancelled
            $table->string('badge_color', 30)->default('gray'); // gray, brand, amber, emerald, red
            $table->string('description', 255)->nullable();
            $table->boolean('is_terminal')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('name', 80);
            $table->string('channel', 20)->default('cashier'); // cashier | online | both
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('master_lookups', function (Blueprint $table) {
            $table->id();
            $table->string('group', 40)->index(); // lead_source, symptom_category, fault_category
            $table->string('code', 60);
            $table->string('name', 120);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['group', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_lookups');
        Schema::dropIfExists('payment_methods');
        Schema::dropIfExists('order_statuses');
    }
};
