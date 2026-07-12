<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('exercise_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exercise_id')->constrained()->cascadeOnDelete();
            $table->string('locale')->index();
            $table->string('title');
            $table->text('description')->nullable();
            $table->text('steps')->nullable();
            $table->text('benefit')->nullable();
            $table->unique(['exercise_id', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exercise_translations');
    }
};
