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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->string('code', 20);

            $table->string('fullname');
            $table->string('email');
            $table->string('phone');
            $table->string('address');
            $table->string('province_id', 10)->nullable();
            $table->string('district_id', 10)->nullable();
            $table->string('ward_id', 10)->nullable();
            $table->text('description')->nullable();

            $table->string('fullname_recipient')->nullable();
            $table->string('phone_recipient')->nullable();

            $table->string('name_company')->nullable();
            $table->string('address_company')->nullable();
            $table->string('taxcode_company')->nullable();

            $table->string('method')->nullable();

            $table->longtext('coupon')->nullable();
            $table->integer('discount_total')->nullable();

            $table->string('shipping')->nullable();

            $table->longtext('cart')->nullable();
            
            $table->string('status')->nullable();
            
            $table->unsignedBigInteger('customer_id')->nullable();

            $table->timestamp('deleted_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
