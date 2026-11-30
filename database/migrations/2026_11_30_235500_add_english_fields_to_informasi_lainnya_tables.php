<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('keterbukaan_informasis', function (Blueprint $table) {
            if (!Schema::hasColumn('keterbukaan_informasis', 'JudulEn')) {
                $table->string('JudulEn')->nullable()->after('Judul');
            }
            if (!Schema::hasColumn('keterbukaan_informasis', 'DeskripsiEn')) {
                $table->text('DeskripsiEn')->nullable()->after('Deskripsi');
            }
        });

        Schema::table('lembaga_penunjangs', function (Blueprint $table) {
            if (!Schema::hasColumn('lembaga_penunjangs', 'AfiliasiEn')) {
                $table->string('AfiliasiEn')->nullable()->after('Afiliasi');
            }
            if (!Schema::hasColumn('lembaga_penunjangs', 'KantorPusatEn')) {
                $table->text('KantorPusatEn')->nullable()->after('KantorPusat');
            }
            if (!Schema::hasColumn('lembaga_penunjangs', 'CabangEn')) {
                $table->text('CabangEn')->nullable()->after('Cabang');
            }
        });

        DB::table('keterbukaan_informasis')
            ->whereNull('JudulEn')
            ->whereNotNull('Judul')
            ->update(['JudulEn' => DB::raw('Judul')]);

        DB::table('keterbukaan_informasis')
            ->whereNull('DeskripsiEn')
            ->whereNotNull('Deskripsi')
            ->update(['DeskripsiEn' => DB::raw('Deskripsi')]);

        DB::table('lembaga_penunjangs')
            ->whereNull('AfiliasiEn')
            ->whereNotNull('Afiliasi')
            ->update(['AfiliasiEn' => DB::raw('Afiliasi')]);

        DB::table('lembaga_penunjangs')
            ->whereNull('KantorPusatEn')
            ->whereNotNull('KantorPusat')
            ->update(['KantorPusatEn' => DB::raw('KantorPusat')]);

        DB::table('lembaga_penunjangs')
            ->whereNull('CabangEn')
            ->whereNotNull('Cabang')
            ->update(['CabangEn' => DB::raw('Cabang')]);
    }

    public function down(): void
    {
        Schema::table('keterbukaan_informasis', function (Blueprint $table) {
            $cols = array_filter(['JudulEn', 'DeskripsiEn'], fn ($c) => Schema::hasColumn('keterbukaan_informasis', $c));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('lembaga_penunjangs', function (Blueprint $table) {
            $cols = array_filter(['AfiliasiEn', 'KantorPusatEn', 'CabangEn'], fn ($c) => Schema::hasColumn('lembaga_penunjangs', $c));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
