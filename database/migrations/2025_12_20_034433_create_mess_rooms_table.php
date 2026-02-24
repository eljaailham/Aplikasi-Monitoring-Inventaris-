<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mess_rooms', function (Blueprint $table) {
            $table->id();
            $table->string('no_kamar', 20)->unique();
            $table->string('gedung', 50)->nullable();
            $table->string('lantai', 10)->nullable();
            $table->unsignedTinyInteger('kapasitas')->default(1);
            $table->enum('status', ['kosong', 'terisi', 'maintenance'])->default('kosong');
            $table->text('fasilitas')->nullable();
            $table->date('last_maintenance')->nullable();
            $table->foreignId('kategori_id')->nullable()->constrained('mess_categories')->nullOnDelete();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mess_rooms');
    }
};
