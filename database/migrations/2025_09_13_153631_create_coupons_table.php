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
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();

            $table->string('name')->nullable();
            $table->text('description')->nullable();

            $table->string('code')->unique(); // mã giảm giá

            $table->string('type')->nullable(); // loại mã
            $table->enum('discount_type', ['percent', 'fixed'])->default('fixed'); // kiểu giảm giá
            $table->tinyInteger('is_free_shipping')->default(0);

            $table->integer('quantity')->nullable();
            $table->integer('quantity_used')->default(0); // số lần đã sử dụng

            $table->integer('discount')->nullable(); // giá trị giảm
            $table->integer('max_discount')->default(0); // giảm tối đa
            $table->integer('payment_limit')->nullable(); // điều kiện đơn hàng tối thiểu

            $table->timestamp('startDate');
            $table->timestamp('endDate')->nullable();
            $table->string('neverEndDate')->nullable();

            $table->tinyInteger('show')->default(0);
            $table->tinyInteger('publish')->default(0);

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users');

            $table->timestamp('deleted_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
