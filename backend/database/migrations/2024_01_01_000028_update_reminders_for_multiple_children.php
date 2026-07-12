<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reminders', function (Blueprint $table) {
            $table->foreignId('child_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
            $table->foreignId('development_plan_id')->nullable()->after('child_id');
            $table->json('days_of_week')->nullable()->after('frequency');
            $table->json('exercise_categories')->nullable()->after('days_of_week');
            $table->text('message')->nullable()->after('exercise_categories');
        });
    }

    public function down(): void
    {
        Schema::table('reminders', function (Blueprint $table) {
            $table->dropColumn(['child_id', 'development_plan_id', 'days_of_week', 'exercise_categories', 'message']);
        });
    }
};
