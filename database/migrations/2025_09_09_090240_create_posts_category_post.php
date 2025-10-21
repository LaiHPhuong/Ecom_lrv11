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
        Schema::create('posts_category_post', function (Blueprint $table) {
            $table->id();

            $table->unsignedbigInteger('post_category_id');
            $table->foreign('post_category_id')->references('id')->on('post_categorys')->onDelete('cascade');

            $table->unsignedbigInteger('post_id');
            $table->foreign('post_id')->references('id')->on('posts')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts_category_post');
    }
};
