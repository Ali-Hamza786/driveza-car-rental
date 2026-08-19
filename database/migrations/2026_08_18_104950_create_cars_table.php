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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->decimal('rate');
            $table->tinyInteger('fuel_type');
            $table->tinyInteger('car_type');
            $table->tinyInteger('seats');
            $table->string('image');
            $table->enum('transmission', ['a', 'm']);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_returned')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
