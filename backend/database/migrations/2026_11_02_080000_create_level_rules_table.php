<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('level_rules', function (Blueprint $table) {
            $table->id();
            $table->integer('level')->index();
            $table->string('name', 100);
            $table->integer('min_points')->default(0)->index();
            $table->text('description')->nullable();
            $table->string('badge_icon', 50)->default('award');
            $table->string('badge_color', 50)->default('#10b981');
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('level_rules');
    }
};
