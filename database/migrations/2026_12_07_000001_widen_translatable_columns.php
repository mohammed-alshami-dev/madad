<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Translatable fields are stored as JSON ({"en": "...", "ar": "..."}).
 * JSON-encoded Arabic takes ~6 bytes per letter, which overflows
 * VARCHAR(191) on MySQL, so these columns become TEXT.
 */
return new class extends Migration
{
    private array $columns = [
        'campaigns' => ['title'],
        'categories' => ['title'],
        'services' => ['title'],
        'sliders' => ['title', 'btn1_text', 'btn2_text'],
        'statistics' => ['title'],
        'events' => ['title'],
        'teams' => ['title', 'position'],
        'testimonials' => ['title', 'position'],
        'settings' => ['value'],
    ];

    public function up(): void
    {
        foreach ($this->columns as $table => $columns) {
            if (! Schema::hasTable($table)) {
                continue;
            }
            Schema::table($table, function (Blueprint $blueprint) use ($table, $columns) {
                foreach ($columns as $column) {
                    if (Schema::hasColumn($table, $column)) {
                        $blueprint->text($column)->nullable()->change();
                    }
                }
            });
        }
    }

    public function down(): void
    {
        // Narrowing back to VARCHAR could truncate data, so this is intentionally a no-op.
    }
};
