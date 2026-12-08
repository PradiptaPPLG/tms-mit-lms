<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->foreignId('instructor_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
        });

        Schema::create('course_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['course_id', 'user_id']);
        });

        Schema::table('topics', function (Blueprint $table) {
            $table->json('blocks')->nullable()->after('summary');
            $table->boolean('allow_task_upload')->default(false)->after('blocks');
            $table->string('task_title')->nullable()->after('allow_task_upload');
        });

        Schema::create('topic_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('topic_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('file_path');
            $table->string('file_name');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('topic_submissions');
        Schema::table('topics', function (Blueprint $table) {
            $table->dropColumn(['blocks', 'allow_task_upload', 'task_title']);
        });
        Schema::dropIfExists('course_user');
        Schema::table('courses', function (Blueprint $table) {
            $table->dropConstrainedForeignId('instructor_id');
        });
    }
};
