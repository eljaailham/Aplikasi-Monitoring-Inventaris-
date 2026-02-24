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
        // First update any existing 'maintenance' status to 'kosong' to avoid data error
        if (Schema::hasColumn('mess_rooms', 'status')) {
             DB::table('mess_rooms')->where('status', 'maintenance')->update(['status' => 'kosong']);
             // Modify column to enforce new enum
             DB::statement("ALTER TABLE mess_rooms MODIFY COLUMN status ENUM('terisi', 'kosong') DEFAULT 'kosong'");
        } else {
             Schema::table('mess_rooms', function (Blueprint $table) {
                $table->enum('status', ['terisi', 'kosong'])->default('kosong')->after('no_kamar');
             });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to include 'maintenance'
        DB::statement("ALTER TABLE mess_rooms MODIFY COLUMN status ENUM('kosong', 'terisi', 'maintenance') DEFAULT 'kosong'");
    }
};
