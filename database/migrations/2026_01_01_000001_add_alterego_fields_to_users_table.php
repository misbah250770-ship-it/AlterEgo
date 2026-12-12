<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['student', 'teacher', 'admin'])->default('student')->after('password')->index();
            $table->enum('teacher_status', ['none', 'pending', 'approved', 'rejected'])->default('none')->after('role')->index();
            $table->string('avatar')->nullable()->after('teacher_status');
            $table->text('bio')->nullable()->after('avatar');
            $table->unsignedBigInteger('xp')->default(0)->after('bio')->index();
            $table->unsignedInteger('level')->default(1)->after('xp');
            $table->unsignedInteger('streak')->default(0)->after('level');
            $table->date('last_activity_date')->nullable()->after('streak');
            $table->string('locale', 5)->default('id')->after('last_activity_date');
            $table->string('theme', 10)->default('system')->after('locale');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'teacher_status',
                'avatar',
                'bio',
                'xp',
                'level',
                'streak',
                'last_activity_date',
                'locale',
                'theme',
            ]);
        });
    }
};
