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
        Schema::create('menus', function (Blueprint $table) {
            $table->id();

            $table->unsignedbigInteger('menu_group_id');
            $table->foreign('menu_group_id')->references('id')->on('menu_groups')->onDelete('cascade');

            $table->integer('parent_id')->default(0);
            $table->string('order')->nullable();

            $table->string('name')->nullable();
            $table->string('canonical')->nullable();
            $table->string('model')->nullable();

            $table->string('image')->nullable();
            $table->string('icon')->nullable();

            $table->unsignedbigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            $table->unsignedbigInteger('language_id');
            $table->foreign('language_id')->references('id')->on('languages')->onDelete('cascade');
            
            $table->tinyInteger('publish')->default(0);
            $table->timestamp('deleted_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
