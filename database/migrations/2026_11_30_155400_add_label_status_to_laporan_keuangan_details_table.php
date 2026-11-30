<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan_keuangan_details', function (Blueprint $table) {
            $table->string('LabelStatus', 50)->nullable()->after('Bahasa');
        });
    }

    public function down(): void
    {
        Schema::table('laporan_keuangan_details', function (Blueprint $table) {
            $table->dropColumn('LabelStatus');
        });
    }
};
