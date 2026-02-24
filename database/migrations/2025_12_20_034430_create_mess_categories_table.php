<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mess_categories', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        DB::table('mess_categories')->insert([
            ['nama' => 'Single', 'keterangan' => 'Kamar untuk 1 orang', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Double', 'keterangan' => 'Kamar untuk 2 orang', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Dormitory', 'keterangan' => 'Kamar asrama untuk 4+ orang', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'VIP', 'keterangan' => 'Kamar khusus tamu/manajemen', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('mess_categories');
    }
};
