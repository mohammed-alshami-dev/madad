<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * What one unit of the campaign costs (one hot meal, one winter kit...).
 * The donation page uses it to show what a gift covers.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('campaigns', function (Blueprint $table) {
            $table->decimal('unit_cost', 10, 2)->nullable()->after('goal');
            $table->text('unit_label')->nullable()->after('unit_cost'); // {"en": "...", "ar": "..."}
        });
    }

    public function down(): void
    {
        Schema::table('campaigns', function (Blueprint $table) {
            $table->dropColumn(['unit_cost', 'unit_label']);
        });
    }
};
