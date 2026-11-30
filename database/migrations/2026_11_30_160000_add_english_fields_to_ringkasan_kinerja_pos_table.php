<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ringkasan_kinerja_pos', function (Blueprint $table) {
            $table->string('NamaPosEn')->nullable()->after('NamaPos');
            $table->string('CatatanEn')->nullable()->after('Catatan');
        });

        $enMap = [
            'pendapatan_usaha' => ['NamaPosEn' => 'Revenue', 'CatatanEn' => null],
            'beban_pokok' => ['NamaPosEn' => 'Cost of Goods Sold', 'CatatanEn' => null],
            'laba_bruto' => ['NamaPosEn' => 'Gross Profit', 'CatatanEn' => null],
            'laba_entitas_induk' => ['NamaPosEn' => 'Owners of the Parent', 'CatatanEn' => 'Profit attributable to:'],
            'kepentingan_non_pengendali' => ['NamaPosEn' => 'Non-Controlling Interest', 'CatatanEn' => null],
            'laba_bersih' => ['NamaPosEn' => 'Net Profit for the Year', 'CatatanEn' => null],
            'laba_per_saham' => ['NamaPosEn' => 'Basic Earnings per Share (IDR)', 'CatatanEn' => null],
            'aset_lancar' => ['NamaPosEn' => 'Total Current Assets', 'CatatanEn' => null],
            'aset_tidak_lancar' => ['NamaPosEn' => 'Total Non-Current Assets', 'CatatanEn' => null],
            'total_aset' => ['NamaPosEn' => 'Total Assets', 'CatatanEn' => null],
            'liabilitas_pendek' => ['NamaPosEn' => 'Total Current Liabilities', 'CatatanEn' => null],
            'liabilitas_panjang' => ['NamaPosEn' => 'Total Non-Current Liabilities', 'CatatanEn' => null],
            'total_liabilitas' => ['NamaPosEn' => 'Total Liabilities', 'CatatanEn' => null],
            'total_ekuitas' => ['NamaPosEn' => 'Total Equity', 'CatatanEn' => null],
            'marjin_laba_bersih' => ['NamaPosEn' => 'Net Profit Margin (%)', 'CatatanEn' => null],
            'roe' => ['NamaPosEn' => 'Return on Equity (ROE) (%)', 'CatatanEn' => null],
            'roa' => ['NamaPosEn' => 'Return on Assets (ROA) (%)', 'CatatanEn' => null],
            'rasio_lancar' => ['NamaPosEn' => 'Current Ratio (x)', 'CatatanEn' => null],
            'der' => ['NamaPosEn' => 'Debt to Equity Ratio (DER) (x)', 'CatatanEn' => null],
            'harga_saham' => ['NamaPosEn' => 'Closing Share Price (IDR)', 'CatatanEn' => null],
            'kapitalisasi_pasar' => ['NamaPosEn' => 'Market Capitalization (Billion IDR)', 'CatatanEn' => null],
            'dividen_per_saham' => ['NamaPosEn' => 'Dividend per Share (IDR)', 'CatatanEn' => null],
            'arus_kas_konsolidasian' => ['NamaPosEn' => 'Consolidated Cash Flow', 'CatatanEn' => null],
        ];

        foreach ($enMap as $kodePos => $values) {
            DB::table('ringkasan_kinerja_pos')
                ->where('KodePos', $kodePos)
                ->update($values);
        }
    }

    public function down(): void
    {
        Schema::table('ringkasan_kinerja_pos', function (Blueprint $table) {
            $table->dropColumn(['NamaPosEn', 'CatatanEn']);
        });
    }
};
