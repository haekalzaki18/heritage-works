<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique(); // URL ramah SEO (misal: kaos-heritage-hitam)
            $table->decimal('price', 12, 2); // Harga baju
            $table->integer('stock')->default(0); // Jumlah stok di gudang
            $table->enum('size', ['S', 'M', 'L', 'XL', 'XXL', 'All Size'])->default('All Size'); // Ukuran standar apparel
            $table->string('image')->nullable();
            $table->json('gallery')->nullable(); 
            $table->text('description')->nullable(); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
