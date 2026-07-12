<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('development_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->json('categories');
            $table->string('age_group')->nullable();
            $table->integer('weeks')->default(4);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->enum('status', ['draft', 'active', 'completed', 'paused'])->default('draft');
            $table->boolean('is_template')->default(false);
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
        });

        Schema::create('plan_days', function (Blueprint $table) {
            $table->id();
            $table->foreignId('development_plan_id')->constrained()->cascadeOnDelete();
            $table->integer('week_number');
            $table->integer('day_number');
            $table->date('planned_date')->nullable();
            $table->boolean('is_completed')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('plan_day_exercises', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_day_id')->constrained()->cascadeOnDelete();
            $table->foreignId('exercise_id')->constrained();
            $table->integer('order')->default(0);
            $table->boolean('is_completed')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_day_exercises');
        Schema::dropIfExists('plan_days');
        Schema::dropIfExists('development_plans');
    }
};
