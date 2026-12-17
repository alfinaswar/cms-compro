<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('laporan_keuangan_details')) {
            return;
        }

        Schema::table('laporan_keuangan_details', function (Blueprint $table) {
            if (!Schema::hasColumn('laporan_keuangan_details', 'JudulEn')) {
                $table->string('JudulEn', 255)->nullable()->after('Judul');
            }
            if (!Schema::hasColumn('laporan_keuangan_details', 'DeskripsiEn')) {
                $table->text('DeskripsiEn')->nullable()->after('Deskripsi');
            }
            if (!Schema::hasColumn('laporan_keuangan_details', 'LabelStatusEn')) {
                $table->string('LabelStatusEn', 50)->nullable();
            }
            if (Schema::hasColumn('laporan_keuangan_details', 'Bahasa')) {
                $table->string('Bahasa', 10)->default('BOTH')->nullable()->change();
            }
        });

        // Jadikan laporan ID lama tampil di ID & EN (fallback ke judul ID sampai JudulEn diisi)
        if (Schema::hasColumn('laporan_keuangan_details', 'Bahasa')) {
            DB::table('laporan_keuangan_details')
                ->where('Bahasa', 'ID')
                ->update(['Bahasa' => 'BOTH']);
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('laporan_keuangan_details')) {
            return;
        }

        if (Schema::hasColumn('laporan_keuangan_details', 'Bahasa')) {
            DB::table('laporan_keuangan_details')
                ->where('Bahasa', 'BOTH')
                ->update(['Bahasa' => 'ID']);
        }

        Schema::table('laporan_keuangan_details', function (Blueprint $table) {
            $cols = array_values(array_filter(
                ['JudulEn', 'DeskripsiEn', 'LabelStatusEn'],
                fn ($col) => Schema::hasColumn('laporan_keuangan_details', $col)
            ));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
