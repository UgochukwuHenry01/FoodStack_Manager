<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('foods', function (Blueprint $table) {
            $table->string('category')->nullable()->after('price');
            $table->string('market')->nullable()->default('Lagos')->after('category');
            $table->float('rating')->nullable()->default(0)->after('market');
            $table->string('unit')->nullable()->default('kg')->after('rating');
        });
    }

    public function down(): void
    {
        Schema::table('foods', function (Blueprint $table) {
            $table->dropColumn(['category', 'market', 'rating', 'unit']);
        });
    }
};
