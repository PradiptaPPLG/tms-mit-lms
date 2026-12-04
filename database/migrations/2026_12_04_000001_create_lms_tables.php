<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->default('Bootcamp');
            $table->string('level')->default('Pemula - Menengah');
            $table->string('instructor_name')->default('Tim Instruktur MIT');
            $table->text('description')->nullable();
            $table->unsignedInteger('duration_hours')->default(12);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('topics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('order')->default(1);
            $table->string('title');
            $table->text('summary')->nullable();
            $table->timestamps();
        });

        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('topic_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('order')->default(1);
            $table->string('title');
            $table->string('type')->default('article'); // article, video, modul
            $table->unsignedInteger('duration_minutes')->default(15);
            $table->longText('content')->nullable();
            $table->string('video_url')->nullable();
            $table->timestamps();
        });

        Schema::create('material_progress', function (Blueprint $table) {
            $table->id();
            $table->string('session_key')->default('guest');
            $table->foreignId('material_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_completed')->default(true);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['session_key', 'material_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_progress');
        Schema::dropIfExists('materials');
        Schema::dropIfExists('topics');
        Schema::dropIfExists('courses');
    }
};
