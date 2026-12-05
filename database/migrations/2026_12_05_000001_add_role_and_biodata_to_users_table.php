<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('name');
            $table->string('role')->default('peserta')->after('email'); // peserta | admin
            $table->string('phone')->nullable()->after('role');
            $table->string('institution')->nullable()->after('phone');
            $table->string('interest')->nullable()->after('institution');
            $table->text('bio')->nullable()->after('interest');
        });

        Schema::table('material_progress', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('material_progress', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'role', 'phone', 'institution', 'interest', 'bio']);
        });
    }
};
