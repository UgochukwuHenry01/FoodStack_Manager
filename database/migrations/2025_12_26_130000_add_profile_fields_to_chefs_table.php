<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chefs', function (Blueprint $table) {
            if (! Schema::hasColumn('chefs', 'name')) {
                $table->string('name')->nullable();
            }
            if (! Schema::hasColumn('chefs', 'specialty')) {
                $table->string('specialty')->nullable();
            }
            if (! Schema::hasColumn('chefs', 'years_experience')) {
                $table->unsignedSmallInteger('years_experience')->nullable();
            }
            if (! Schema::hasColumn('chefs', 'bio')) {
                $table->text('bio')->nullable();
            }
            if (! Schema::hasColumn('chefs', 'is_verified')) {
                $table->boolean('is_verified')->default(false);
            }
            if (! Schema::hasColumn('chefs', 'is_approved')) {
                $table->boolean('is_approved')->default(false);
            }
            if (! Schema::hasColumn('chefs', 'hourly_rate')) {
                $table->decimal('hourly_rate', 8, 2)->nullable();
            }
            if (! Schema::hasColumn('chefs', 'per_meal_rate')) {
                $table->decimal('per_meal_rate', 8, 2)->nullable();
            }
            if (! Schema::hasColumn('chefs', 'average_rating')) {
                $table->decimal('average_rating', 3, 2)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('chefs', function (Blueprint $table) {
            if (Schema::hasColumn('chefs', 'average_rating')) {
                $table->dropColumn('average_rating');
            }
            if (Schema::hasColumn('chefs', 'per_meal_rate')) {
                $table->dropColumn('per_meal_rate');
            }
            if (Schema::hasColumn('chefs', 'hourly_rate')) {
                $table->dropColumn('hourly_rate');
            }
            if (Schema::hasColumn('chefs', 'is_approved')) {
                $table->dropColumn('is_approved');
            }
            if (Schema::hasColumn('chefs', 'is_verified')) {
                $table->dropColumn('is_verified');
            }
            if (Schema::hasColumn('chefs', 'bio')) {
                $table->dropColumn('bio');
            }
            if (Schema::hasColumn('chefs', 'years_experience')) {
                $table->dropColumn('years_experience');
            }
            if (Schema::hasColumn('chefs', 'specialty')) {
                $table->dropColumn('specialty');
            }
            if (Schema::hasColumn('chefs', 'name')) {
                $table->dropColumn('name');
            }
        });
    }
};
