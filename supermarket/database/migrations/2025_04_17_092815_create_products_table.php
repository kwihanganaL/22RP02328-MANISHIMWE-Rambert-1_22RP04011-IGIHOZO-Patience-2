<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('itemname')->nullable();
            $table->text('description');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->integer('quantity')->nullable();
            $table->decimal('unitprice', 10, 2);
            $table->decimal('total_stock_value', 12, 2);
            $table->string('status')->default('in_stock');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
