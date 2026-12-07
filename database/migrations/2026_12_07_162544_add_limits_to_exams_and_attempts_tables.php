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
        Schema::table('exams', function (Blueprint $table) {
            $table->unsignedInteger('duration_minutes')->default(30);
            $table->unsignedInteger('max_attempts')->default(3);
        });

        Schema::table('exam_attempts', function (Blueprint $table) {
            $table->unsignedInteger('duration_minutes')->nullable();
            $table->timestamp('cooldown_until')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('exam_attempts', function (Blueprint $table) {
            $table->dropColumn(['duration_minutes', 'cooldown_until']);
        });

        Schema::table('exams', function (Blueprint $table) {
            $table->dropColumn(['duration_minutes', 'max_attempts']);
        });
    }
};
