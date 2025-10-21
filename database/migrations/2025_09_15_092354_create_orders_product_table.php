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
        Schema::create('orders_product', function (Blueprint $table) {
            $table->id();

            $table->unsignedbigInteger('order_id');
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            $table->unsignedbigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products');

            $table->string('uuid')->nullable();
            
            $table->integer('quantity')->nullable();
            $table->integer('price_old')->nullable();
            $table->integer('price')->nullable();
            $table->longtext('option')->nullable();

            $table->string('name_default')->nullable();
            $table->string('name_locale')->nullable();
            $table->string('locale')->nullable();

            //$table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders_product');
    }
};
