<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 100)->unique();
            $table->string('name_id', 120);
            $table->string('name_en', 120);
            $table->text('description_id')->nullable();
            $table->text('description_en')->nullable();
            $table->string('icon', 50)->default('code');
            $table->string('color_accent', 20)->default('#E10600');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->string('slug', 160)->unique();
            $table->string('title_id', 200);
            $table->string('title_en', 200);
            $table->string('subtitle_id', 255)->nullable();
            $table->string('subtitle_en', 255)->nullable();
            $table->text('description_id');
            $table->text('description_en');
            $table->enum('level', ['beginner', 'intermediate', 'advanced'])->default('beginner')->index();
            $table->enum('language', ['id', 'en', 'bilingual'])->default('bilingual')->index();
            $table->string('thumbnail')->nullable();
            $table->enum('status', ['draft', 'pending', 'published'])->default('draft')->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->unsignedSmallInteger('estimated_hours')->default(4);
            $table->decimal('rating_avg', 3, 2)->default(4.80);
            $table->unsignedInteger('students_count')->default(0);
            $table->timestamps();

            $table->index(['category_id', 'status']);
            $table->index(['teacher_id', 'status']);
        });

        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('title_id', 200);
            $table->string('title_en', 200);
            $table->text('description_id')->nullable();
            $table->text('description_en')->nullable();
            $table->unsignedInteger('sort_order')->default(1);
            $table->timestamps();

            $table->index(['course_id', 'sort_order']);
        });

        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained()->cascadeOnDelete();
            $table->string('slug', 160);
            $table->string('title_id', 200);
            $table->string('title_en', 200);
            $table->longText('content_id');
            $table->longText('content_en');
            $table->string('video_url')->nullable();
            $table->string('image_url')->nullable();
            $table->boolean('has_playground')->default(false);
            $table->text('playground_html')->nullable();
            $table->text('playground_css')->nullable();
            $table->text('playground_js')->nullable();
            $table->unsignedInteger('xp_reward')->default(25);
            $table->unsignedSmallInteger('duration_minutes')->default(10);
            $table->unsignedInteger('sort_order')->default(1);
            $table->timestamps();

            $table->index(['module_id', 'sort_order']);
            $table->unique(['module_id', 'slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lessons');
        Schema::dropIfExists('modules');
        Schema::dropIfExists('courses');
        Schema::dropIfExists('categories');
    }
};
