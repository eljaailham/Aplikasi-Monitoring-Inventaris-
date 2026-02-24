<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicle_categories', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        DB::table('vehicle_categories')->insert([
            ['nama' => 'Light Vehicle', 'keterangan' => 'Kendaraan ringan (sedan, SUV, pickup)', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Heavy Equipment', 'keterangan' => 'Alat berat (excavator, bulldozer)', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Bus', 'keterangan' => 'Kendaraan angkutan karyawan', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Truck', 'keterangan' => 'Kendaraan angkutan barang', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Motorcycle', 'keterangan' => 'Sepeda motor operasional', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_categories');
    }
};
