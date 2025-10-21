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
        Schema::create('attribute_categorys_translations', function (Blueprint $table) {
            $table->id();

            $table->string('name')->nullable();

            $table->unsignedbigInteger('attribute_category_id');
            $table->foreign('attribute_category_id')->references('id')->on('attribute_categorys')->onDelete('cascade');
            $table->unsignedbigInteger('language_id');
            $table->foreign('language_id')->references('id')->on('languages')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attribute_categorys_translations');
    }
};
