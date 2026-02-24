<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->text('value')->nullable();
            $table->string('type', 20)->default('text');
            $table->string('group', 50)->default('general');
            $table->timestamps();
        });

        // Insert default settings
        DB::table('settings')->insert([
            ['key' => 'app_name', 'value' => 'GA Inventaris', 'type' => 'text', 'group' => 'company', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'company_name', 'value' => 'PT. Cipta Kridatama', 'type' => 'text', 'group' => 'company', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'site_name', 'value' => 'Site BIB', 'type' => 'text', 'group' => 'company', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'company_address', 'value' => 'Kalimantan Timur', 'type' => 'text', 'group' => 'company', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'company_phone', 'value' => '-', 'type' => 'text', 'group' => 'company', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'company_email', 'value' => 'ga@ciptakridatama.com', 'type' => 'text', 'group' => 'company', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'logo_path', 'value' => '', 'type' => 'file', 'group' => 'company', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'theme_color', 'value' => '#1e40af', 'type' => 'color', 'group' => 'theme', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'sidebar_color', 'value' => '#1e40af', 'type' => 'color', 'group' => 'theme', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'low_stock_alert', 'value' => '1', 'type' => 'boolean', 'group' => 'notification', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'service_alert', 'value' => '1', 'type' => 'boolean', 'group' => 'notification', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'service_alert_days', 'value' => '7', 'type' => 'number', 'group' => 'notification', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
