<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('badges', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 100)->unique();
            $table->string('name_id', 120);
            $table->string('name_en', 120);
            $table->text('description_id');
            $table->text('description_en');
            $table->string('icon', 50)->default('award');
            $table->string('criteria_type', 60)->default('manual');
            $table->unsignedInteger('criteria_value')->default(1);
            $table->unsignedInteger('xp_bonus')->default(50);
            $table->timestamps();
        });

        Schema::create('badge_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('badge_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamp('awarded_at');
            $table->timestamps();

            $table->unique(['badge_id', 'user_id']);
        });

        Schema::create('point_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->integer('points');
            $table->string('source_type', 60);
            $table->unsignedBigInteger('source_id')->nullable();
            $table->string('description_id', 255);
            $table->string('description_en', 255);
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('point_logs');
        Schema::dropIfExists('badge_user');
        Schema::dropIfExists('badges');
    }
};
