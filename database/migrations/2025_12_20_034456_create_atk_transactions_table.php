<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('atk_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('atk_items')->cascadeOnDelete();
            $table->enum('tipe', ['masuk', 'keluar', 'pinjam', 'kembali']);
            $table->unsignedInteger('jumlah');
            $table->date('tanggal');
            $table->string('peminjam', 100)->nullable();
            $table->string('departemen', 100)->nullable();
            $table->text('keterangan')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('atk_transactions');
    }
};
