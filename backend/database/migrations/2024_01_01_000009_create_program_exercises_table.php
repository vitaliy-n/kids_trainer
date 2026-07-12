<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('program_exercises', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained()->cascadeOnDelete();
            $table->foreignId('exercise_id')->constrained()->cascadeOnDelete();
            $table->integer('order')->default(0);
            $table->integer('repetitions')->default(1);
            $table->unique(['program_id', 'exercise_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_exercises');
    }
};
