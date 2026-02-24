<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('no_polisi', 20)->unique();
            $table->string('vin', 50)->nullable();
            $table->string('jenis', 100)->nullable();
            $table->string('merk', 100)->nullable();
            $table->string('model', 100)->nullable();
            $table->year('tahun')->nullable();
            $table->string('warna', 50)->nullable();
            $table->unsignedInteger('km_terakhir')->default(0);
            $table->date('servis_next')->nullable();
            $table->enum('kondisi', ['baik', 'rusak_ringan', 'rusak_berat'])->default('baik');
            $table->decimal('nilai_aset', 15, 2)->default(0);
            $table->string('pic', 100)->nullable();
            $table->string('lokasi', 100)->default('Site BIB');
            $table->foreignId('kategori_id')->nullable()->constrained('vehicle_categories')->nullOnDelete();
            $table->text('keterangan')->nullable();
            $table->string('foto', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
