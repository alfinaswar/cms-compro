<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dokumen_tata_kelolas', function (Blueprint $table) {
            if (!Schema::hasColumn('dokumen_tata_kelolas', 'JudulEn')) {
                $table->string('JudulEn')->nullable()->after('Judul');
            }
            if (!Schema::hasColumn('dokumen_tata_kelolas', 'DeskripsiEn')) {
                $table->text('DeskripsiEn')->nullable()->after('Deskripsi');
            }
            if (!Schema::hasColumn('dokumen_tata_kelolas', 'LabelFile1')) {
                $table->string('LabelFile1')->nullable()->after('FileSize');
            }
            if (!Schema::hasColumn('dokumen_tata_kelolas', 'LabelFile1En')) {
                $table->string('LabelFile1En')->nullable()->after('LabelFile1');
            }
            if (!Schema::hasColumn('dokumen_tata_kelolas', 'PathFile2')) {
                $table->string('PathFile2')->nullable()->after('LabelFile1En');
            }
            if (!Schema::hasColumn('dokumen_tata_kelolas', 'FileSize2')) {
                $table->string('FileSize2')->nullable()->after('PathFile2');
            }
            if (!Schema::hasColumn('dokumen_tata_kelolas', 'LabelFile2')) {
                $table->string('LabelFile2')->nullable()->after('FileSize2');
            }
            if (!Schema::hasColumn('dokumen_tata_kelolas', 'LabelFile2En')) {
                $table->string('LabelFile2En')->nullable()->after('LabelFile2');
            }
        });

        // Backfill JudulEn & DeskripsiEn dari data eksisting yang sudah berbahasa Inggris
        DB::table('dokumen_tata_kelolas')
            ->whereNull('JudulEn')
            ->whereNotNull('Judul')
            ->update(['JudulEn' => DB::raw('Judul')]);

        DB::table('dokumen_tata_kelolas')
            ->whereNull('DeskripsiEn')
            ->whereNotNull('Deskripsi')
            ->update(['DeskripsiEn' => DB::raw('Deskripsi')]);
    }

    public function down(): void
    {
        Schema::table('dokumen_tata_kelolas', function (Blueprint $table) {
            $cols = array_filter([
                'JudulEn', 'DeskripsiEn',
                'LabelFile1', 'LabelFile1En',
                'PathFile2', 'FileSize2', 'LabelFile2', 'LabelFile2En',
            ], fn ($c) => Schema::hasColumn('dokumen_tata_kelolas', $c));

            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
