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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category'); // ready_made, custom_base
            $table->decimal('price', 10, 2);
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->string('stock_status')->default('in_stock');
            $table->integer('stock_quantity')->default(0);
            $table->boolean('is_active')->default(true);
            // Product details for ready-made
            $table->string('flower_type')->nullable();
            $table->string('color')->nullable();
            $table->string('paper_type')->nullable();
            // Filters
            $table->string('theme')->nullable(); // romantic, birthday, etc.
            $table->string('size')->nullable(); // small, medium, large
            $table->timestamps();
        });

        Schema::create('custom_elements', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // flower, color, size, paper
            $table->string('name');
            $table->decimal('price_modifier', 10, 2)->default(0);
            $table->string('image_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('stock_quantity')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('custom_elements');
        Schema::dropIfExists('products');
    }
};
