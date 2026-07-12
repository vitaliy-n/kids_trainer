<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('children', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('age_group');
            $table->string('avatar')->nullable()->after('is_active');
            $table->text('notes')->nullable()->after('avatar');
        });
    }

    public function down(): void
    {
        Schema::table('children', function (Blueprint $table) {
            $table->dropColumn(['is_active', 'avatar', 'notes']);
        });
    }
};
