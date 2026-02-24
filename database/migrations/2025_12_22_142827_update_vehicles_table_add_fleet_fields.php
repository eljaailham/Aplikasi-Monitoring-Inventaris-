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
        // Block 1: Renames
        Schema::table('vehicles', function (Blueprint $table) {
            if (Schema::hasColumn('vehicles', 'no_polisi')) {
                $table->renameColumn('no_polisi', 'police_number');
                $table->renameColumn('vin', 'chassis_number'); 
                $table->renameColumn('merk', 'brand');
                $table->renameColumn('tahun', 'year');
                $table->renameColumn('km_terakhir', 'last_km');
                $table->renameColumn('servis_next', 'next_service_date');
                $table->renameColumn('keterangan', 'notes');
                $table->renameColumn('foto', 'photo_path');
                $table->renameColumn('kategori_id', 'category_id');
            }
        });

        // Block 2: Additions
        Schema::table('vehicles', function (Blueprint $table) {
             $table->string('hull_number')->nullable()->after('police_number');
             $table->string('engine_number')->unique()->nullable()->after('chassis_number');
             $table->date('commissioning_expired_date')->nullable()->after('engine_number');
             
             $table->foreignId('condition_id')->nullable()->after('last_km')->constrained('conditions')->nullOnDelete();
             $table->foreignId('department_id')->nullable()->after('category_id')->constrained('departments')->nullOnDelete();
        });

        // Block 3: Drops
        Schema::table('vehicles', function (Blueprint $table) {
           if (Schema::hasColumn('vehicles', 'kondisi')) {
                $table->dropColumn(['kondisi']);
           }
           if (Schema::hasColumn('vehicles', 'pic')) {
                $table->dropColumn(['pic']);
           }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
             // We won't strictly implement reverse for this messy recovery scenario perfectly,
             // but we'll try best effort.
             $table->dropColumn(['hull_number', 'engine_number', 'commissioning_expired_date']);
             $table->dropForeign(['condition_id']);
             $table->dropColumn('condition_id');
             $table->dropForeign(['department_id']);
             $table->dropColumn('department_id');
             
             $table->enum('kondisi', ['baik', 'rusak_ringan', 'rusak_berat'])->default('baik');
             $table->string('pic', 100)->nullable();
             
             $table->renameColumn('police_number', 'no_polisi');
             $table->renameColumn('chassis_number', 'vin');
             $table->renameColumn('brand', 'merk');
             $table->renameColumn('year', 'tahun');
             $table->renameColumn('last_km', 'km_terakhir');
             $table->renameColumn('next_service_date', 'servis_next');
             $table->renameColumn('notes', 'keterangan');
             $table->renameColumn('photo_path', 'foto');
             $table->renameColumn('category_id', 'kategori_id');
        });
    }
};
