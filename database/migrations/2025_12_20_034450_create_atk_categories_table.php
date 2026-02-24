<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('atk_categories', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        DB::table('atk_categories')->insert([
            ['nama' => 'Kertas', 'keterangan' => 'Kertas HVS, kertas foto, dll', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Alat Tulis', 'keterangan' => 'Pulpen, pensil, spidol, dll', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Toner & Tinta', 'keterangan' => 'Toner printer, cartridge', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Perlengkapan Kantor', 'keterangan' => 'Stapler, gunting, lem, dll', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Buku & Map', 'keterangan' => 'Buku tulis, map, ordner, dll', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('atk_categories');
    }
};
