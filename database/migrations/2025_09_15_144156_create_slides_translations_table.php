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
        Schema::create('slides_translations', function (Blueprint $table) {
            $table->id();

            $table->longText('album')->nullable();

            $table->unsignedbigInteger('slide_id');
            $table->foreign('slide_id')->references('id')->on('slides')->onDelete('cascade');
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
        Schema::dropIfExists('slides_translations');
    }
};
