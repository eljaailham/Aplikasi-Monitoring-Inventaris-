<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mess_occupants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('mess_rooms')->cascadeOnDelete();
            $table->string('karyawan_nama', 100);
            $table->string('nik', 30)->nullable();
            $table->string('jabatan', 100)->nullable();
            $table->string('departemen', 100)->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->date('checkin_date');
            $table->date('checkout_date')->nullable();
            $table->enum('status', ['active', 'checkout'])->default('active');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mess_occupants');
    }
};
