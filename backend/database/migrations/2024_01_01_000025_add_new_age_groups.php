<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        DB::table('age_groups')->insertOrIgnore([
            ['slug' => '5-6y', 'name' => '5-6 років', 'min_months' => 60, 'max_months' => 72, 'created_at' => now(), 'updated_at' => now()],
            ['slug' => '6-7y', 'name' => '6-7 років', 'min_months' => 72, 'max_months' => 84, 'created_at' => now(), 'updated_at' => now()],
            ['slug' => '7-8y', 'name' => '7-8 років', 'min_months' => 84, 'max_months' => 96, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        DB::table('age_groups')->whereIn('slug', ['5-6y', '6-7y', '7-8y'])->delete();
    }
};
