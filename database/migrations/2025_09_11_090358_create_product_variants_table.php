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
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();

            $table->unsignedbigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');

            $table->string('name')->nullable();
            $table->string('code')->default(0);

            $table->integer('price')->nullable();
            $table->integer('sale_price')->nullable();

            $table->string('album')->nullable();

            $table->integer('quantity')->nullable();
            $table->string('sku')->default(0);
            $table->string('barcode')->default(0);

            $table->string('file')->nullable();
            $table->string('urlfile')->nullable();

            $table->string('uuid', 36)->unique();

            //$table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
