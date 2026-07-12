<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sticker_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sticker_id')->constrained()->cascadeOnDelete();
            $table->string('locale')->index();
            $table->string('name');
            $table->unique(['sticker_id', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sticker_translations');
    }
};
