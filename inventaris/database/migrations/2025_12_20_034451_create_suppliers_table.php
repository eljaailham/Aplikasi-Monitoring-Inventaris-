<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->string('kontak', 100)->nullable();
            $table->text('alamat')->nullable();
            $table->string('email', 100)->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });

        DB::table('suppliers')->insert([
            ['nama' => 'CV. Mitra Stationery', 'kontak' => '0812-3456-7890', 'alamat' => 'Balikpapan', 'email' => 'mitra@email.com', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'PT. Office Supply', 'kontak' => '0813-9876-5432', 'alamat' => 'Samarinda', 'email' => 'office@email.com', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
