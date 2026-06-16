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
            $table->string('order_number')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type'); // custom, ready_made
            $table->decimal('total_price', 12, 2);
            $table->string('status')->default('pending'); // pending, paid, processing, ready, completed, cancelled
            $table->string('payment_method')->nullable();
            $table->string('payment_proof')->nullable();
            $table->date('pickup_date')->nullable();
            $table->text('notes')->nullable();
            $table->text('card_message')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete(); // Nullable for purely custom orders if implemented that way, but usually linked to a base product
            $table->integer('quantity')->default(1);
            $table->decimal('price', 12, 2);
            $table->json('custom_details')->nullable(); // Stores selected custom elements {flower: "Rose", color: "Red", ...}
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
