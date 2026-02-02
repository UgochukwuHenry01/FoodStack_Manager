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
        Schema::create('chefs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('restaurant_name')->nullable();
            $table->string('location')->nullable();
            $table->string('phone')->nullable();
            $table->string('avatar')->nullable();

            // Profile fields
            $table->string('name')->nullable();
            $table->string('specialty')->nullable();
            $table->unsignedSmallInteger('years_experience')->nullable();
            $table->text('bio')->nullable();

            // Verification & admin approval
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_approved')->default(false);

            // Pricing
            $table->decimal('hourly_rate', 8, 2)->nullable();
            $table->decimal('per_meal_rate', 8, 2)->nullable();

            // cached rating
            $table->decimal('average_rating', 3, 2)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chefs');
    }
};
