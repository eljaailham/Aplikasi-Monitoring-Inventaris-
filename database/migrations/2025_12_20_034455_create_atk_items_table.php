<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('atk_items', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang', 30)->unique()->nullable();
            $table->string('nama', 150);
            $table->foreignId('kategori_id')->nullable()->constrained('atk_categories')->nullOnDelete();
            $table->string('satuan', 30)->default('pcs');
            $table->unsignedInteger('stok')->default(0);
            $table->unsignedInteger('min_stok')->default(5);
            $table->decimal('harga_satuan', 15, 2)->default(0);
            $table->string('lokasi_penyimpanan', 100)->nullable();
            $table->date('expired_date')->nullable();
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->text('keterangan')->nullable();
            $table->string('foto', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('atk_items');
    }
};
