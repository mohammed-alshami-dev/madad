<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** Seeded photos were converted to WebP; point existing rows at the new files. */
    public function up(): void
    {
        foreach (['images' => 'path', 'settings' => 'value'] as $table => $column) {
            DB::table($table)
                ->where($column, 'like', 'uploads/%/madad-%')
                ->whereRaw("$column regexp '\\\\.(jpg|png)$'")
                ->update([$column => DB::raw("regexp_replace($column, '\\\\.(jpg|png)$', '.webp')")]);
        }
    }

    public function down(): void {}
};
