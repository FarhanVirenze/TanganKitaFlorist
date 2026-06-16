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
        Schema::create('flower_color', function (Blueprint $table) {
            $table->id();
            $table->foreignId('flower_id')->constrained('custom_elements')->onDelete('cascade');
            $table->foreignId('color_id')->constrained('custom_elements')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flower_color');
    }
};
