<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['halaman_solusi_subpages', 'halaman_solusi_subpage_translations'] as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (!Schema::hasColumn($tableName, 'SEOTitle')) {
                    $table->string('SEOTitle', 70)->nullable();
                }
                if (!Schema::hasColumn($tableName, 'SEODescription')) {
                    $table->string('SEODescription', 255)->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        foreach (['halaman_solusi_subpages', 'halaman_solusi_subpage_translations'] as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                $cols = array_values(array_filter(
                    ['SEOTitle', 'SEODescription'],
                    fn ($col) => Schema::hasColumn($tableName, $col)
                ));
                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
