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
        Schema::create('showcase_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->string('avatar_url')->nullable();
            $table->string('status');
            $table->string('role');
            $table->text('bio')->nullable();
            $table->text('body_markdown')->nullable();
            $table->string('color_hex')->nullable();
            $table->boolean('is_approved')->default(false);
            $table->string('category');
            $table->integer('rating')->default(0);
            $table->decimal('budget', 15, 2)->default(0);
            $table->decimal('price', 15, 2)->default(0);
            $table->date('registered_date');
            $table->json('metadata')->nullable();
            $table->json('tags')->nullable();
            $table->json('repeater_data')->nullable();
            $table->json('builder_data')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('showcase_items');
    }
};
