<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('transaction_number')->unique();
            $table->enum('type', ['in', 'out', 'adjustment']);
            $table->date('transaction_date');
            $table->string('reference_number')->nullable();
            $table->string('supplier_or_recipient')->nullable();
            $table->string('reason')->nullable(); // e.g. Penjualan, Rusak, Penggunaan Internal, Pembelian
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['store_id', 'type', 'transaction_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_transactions');
    }
};

