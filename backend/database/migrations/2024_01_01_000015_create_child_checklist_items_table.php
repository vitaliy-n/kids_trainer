<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('child_checklist_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained()->cascadeOnDelete();
            $table->foreignId('checklist_item_id')->constrained()->cascadeOnDelete();
            $table->timestamp('achieved_at')->nullable();
            $table->unique(['child_id', 'checklist_item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('child_checklist_items');
    }
};
