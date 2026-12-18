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
            $table->foreignId('store_id')->constrained('stores')->onDelete('cascade');
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('sku');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('unit')->default('pcs');
            $table->integer('stock')->default(0);
            $table->integer('minimum_stock')->default(5);
            $table->decimal('purchase_price', 15, 2)->default(0);
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['store_id', 'sku']);
            $table->index('store_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

