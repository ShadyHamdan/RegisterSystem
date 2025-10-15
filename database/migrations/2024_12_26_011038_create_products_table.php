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
            $table->id();  // Product ID (primary key)

            $table->unsignedBigInteger('store_id');  // Store ID to associate the product with a specific store
            $table->string('name');  // Product name
            $table->text('description')->nullable();  // Product description (nullable)
            $table->string('image')->nullable(); // Product image
            $table->integer('quantity');  // Available stock quantity of the product
            $table->decimal('price', 8, 2);  // Product price (up to 8 digits, with 2 decimals)
            $table->boolean('is_available')->default(true);  // Indicates whether the product is available for purchase (default: true)
            $table->boolean('is_favourite')->default(false);
            $table->boolean('has_discount')->default(false);  // Indicates if the product has a discount (default: false)
            $table->decimal('discount_amount', 8, 2)->nullable();  // Discount amount (nullable, used only if there is a discount)

            $table->integer('sales_count')->default(0);  // Number of times the product has been sold (default: 0)

            $table->timestamps();  // Created at and Updated at timestamps

            // Foreign key constraint for store_id, ensuring product belongs to a store
            $table->foreign('store_id')->references('id')->on('stores')->onDelete('cascade');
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
