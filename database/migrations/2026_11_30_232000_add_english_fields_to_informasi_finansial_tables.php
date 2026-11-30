<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('struktur_kepemilikans', 'KategoriPemegangEn')) {
            Schema::table('struktur_kepemilikans', function (Blueprint $table) {
                $table->string('KategoriPemegangEn')->nullable()->after('KategoriPemegang');
            });
        }

        if (!Schema::hasColumn('skema_pengendalis', 'KeteranganEn')) {
            Schema::table('skema_pengendalis', function (Blueprint $table) {
                $table->text('KeteranganEn')->nullable()->after('Keterangan');
            });
        }

        if (!Schema::hasColumn('entitas_anaks', 'BidangUsahaEn')) {
            Schema::table('entitas_anaks', function (Blueprint $table) {
                $table->text('BidangUsahaEn')->nullable()->after('BidangUsaha');
            });
        }

        // Backfill Struktur Kepemilikan existing English categories to ID + EN
        $kategoriMap = [
            'Individual' => ['KategoriPemegang' => 'Perorangan', 'KategoriPemegangEn' => 'Individual'],
            'Foundation' => ['KategoriPemegang' => 'Yayasan', 'KategoriPemegangEn' => 'Foundation'],
            'Insurance' => ['KategoriPemegang' => 'Asuransi', 'KategoriPemegangEn' => 'Insurance'],
            'Corporation' => ['KategoriPemegang' => 'Korporasi', 'KategoriPemegangEn' => 'Corporation'],
            'Other' => ['KategoriPemegang' => 'Lainnya', 'KategoriPemegangEn' => 'Other'],
        ];

        foreach ($kategoriMap as $oldEn => $values) {
            DB::table('struktur_kepemilikans')
                ->where('KategoriPemegang', $oldEn)
                ->whereNull('KategoriPemegangEn')
                ->update($values);
        }

        // Backfill Entitas Anak BidangUsahaEn from existing English BidangUsaha
        DB::table('entitas_anaks')
            ->whereNull('BidangUsahaEn')
            ->whereNotNull('BidangUsaha')
            ->update(['BidangUsahaEn' => DB::raw('BidangUsaha')]);
    }

    public function down(): void
    {
        if (Schema::hasColumn('struktur_kepemilikans', 'KategoriPemegangEn')) {
            Schema::table('struktur_kepemilikans', function (Blueprint $table) {
                $table->dropColumn('KategoriPemegangEn');
            });
        }

        if (Schema::hasColumn('skema_pengendalis', 'KeteranganEn')) {
            Schema::table('skema_pengendalis', function (Blueprint $table) {
                $table->dropColumn('KeteranganEn');
            });
        }

        if (Schema::hasColumn('entitas_anaks', 'BidangUsahaEn')) {
            Schema::table('entitas_anaks', function (Blueprint $table) {
                $table->dropColumn('BidangUsahaEn');
            });
        }
    }
};
