<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('upi_id')->nullable();
            $table->string('payment_qr_code')->nullable();
            $table->boolean('enable_ads')->default(true);
            $table->boolean('enable_news')->default(true); // For ticker
            $table->boolean('enable_static_pages')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn(['upi_id', 'payment_qr_code', 'enable_ads', 'enable_news', 'enable_static_pages']);
        });
    }
};
