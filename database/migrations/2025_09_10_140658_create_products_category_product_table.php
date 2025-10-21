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
        Schema::create('products_category_product', function (Blueprint $table) {
            $table->id();

            $table->unsignedbigInteger('product_category_id');
            $table->foreign('product_category_id')->references('id')->on('product_categorys')->onDelete('cascade');

            $table->unsignedbigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products_category_product');
    }
};
