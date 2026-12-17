<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('why_choose_us', function (Blueprint $table) {
            if (!Schema::hasColumn('why_choose_us', 'Tipe')) {
                $table->string('Tipe', 30)->default('keunggulan')->after('id');
            }
            if (!Schema::hasColumn('why_choose_us', 'FootIcon')) {
                $table->string('FootIcon', 150)->nullable()->after('Icon');
            }
            if (!Schema::hasColumn('why_choose_us', 'FootColor')) {
                $table->string('FootColor', 50)->nullable()->default('text-brand-600')->after('FootIcon');
            }
        });

        Schema::table('why_choose_us_translations', function (Blueprint $table) {
            if (!Schema::hasColumn('why_choose_us_translations', 'FooterText')) {
                $table->string('FooterText', 255)->nullable()->after('Deskripsi');
            }
        });

        // Seed 4 kartu kapabilitas yang sebelumnya hardcoded di main-alt.blade.php
        if (!DB::table('why_choose_us')->where('Tipe', 'kapabilitas')->exists()) {
            $now = now();
            $items = [
                [
                    'Icon' => 'fa-solid fa-shuffle',
                    'FootIcon' => 'fa-solid fa-bolt',
                    'FootColor' => 'text-brand-600',
                    'Urutan' => 1,
                    'id' => [
                        'Judul' => 'Pendekatan Unik & Agil',
                        'Deskripsi' => 'Tidak seperti kompetitor konvensional, struktur manufaktur kami dirancang untuk responsif terhadap kebutuhan kustomisasi spesifik pelanggan korporat dan kementerian.',
                        'FooterText' => 'Agile & Customer-Centric Production Scheduling',
                    ],
                    'en' => [
                        'Judul' => 'Unique & Agile Approach',
                        'Deskripsi' => 'Unlike conventional competitors, our manufacturing structure is designed to respond to specific customization needs of corporate and government clients.',
                        'FooterText' => 'Agile & Customer-Centric Production Scheduling',
                    ],
                ],
                [
                    'Icon' => 'fa-solid fa-gears',
                    'FootIcon' => 'fa-solid fa-globe',
                    'FootColor' => 'text-brand-600',
                    'Urutan' => 2,
                    'id' => [
                        'Judul' => 'R&D Berkelas Dunia Bersama Mitra Global',
                        'Deskripsi' => 'Bekerja sama dengan Toppan (perusahaan percetakan sekuriti terbesar di dunia), konsorsium kami mendapatkan akses transfer teknologi terkini untuk inovasi berkelanjutan.',
                        'FooterText' => 'Global Alliances: TOPPAN Printing & Innovia Biometrik',
                    ],
                    'en' => [
                        'Judul' => 'World-Class R&D with Global Partners',
                        'Deskripsi' => 'Collaborating with Toppan (largest security printing company in the world), our consortium accesses the latest technology transfer for continuous innovation.',
                        'FooterText' => 'Global Alliances: TOPPAN Printing & Innovia Biometrik',
                    ],
                ],
                [
                    'Icon' => 'fa-solid fa-earth-asia',
                    'FootIcon' => 'fa-solid fa-plane-departure',
                    'FootColor' => 'text-brand-600',
                    'Urutan' => 3,
                    'id' => [
                        'Judul' => 'Rekam Jejak Ekspor Tingkat Nasional',
                        'Deskripsi' => 'Jasuindo adalah entitas security printing terpercaya dan satu-satunya di Indonesia yang dipercaya mengekspor paspor dan komponen kartu identitas ke lebih dari 15 yurisdiksi di seluruh dunia.',
                        'FooterText' => '15+ Sovereign Governments Worldwide Client Base',
                    ],
                    'en' => [
                        'Judul' => 'National-Level Export Track Record',
                        'Deskripsi' => 'Jasuindo is a trusted security printing company and one of the few in Indonesia exporting passports and identity cards to more than 15 jurisdictions worldwide.',
                        'FooterText' => '15+ Sovereign Governments Worldwide Client Base',
                    ],
                ],
                [
                    'Icon' => 'fa-solid fa-award',
                    'FootIcon' => 'fa-solid fa-trophy',
                    'FootColor' => 'text-amber-500',
                    'Urutan' => 4,
                    'id' => [
                        'Judul' => 'Akreditasi Tertinggi & Tata Kelola Bersih',
                        'Deskripsi' => 'Sembilan kali penghargaan Forbes Asia "Best Under a Billion", akreditasi operasional BOTAISUPAI, akreditasi Bank Indonesia, serta standar keamanan PCI-DSS Level 1.',
                        'FooterText' => '9x Forbes Asia & Indonesia Best Under a Billion Honoree',
                    ],
                    'en' => [
                        'Judul' => 'Highest Accreditation & Clean Governance',
                        'Deskripsi' => 'Accredited by Forbes Asia "Best Under a Billion", operational certification BOTAISUPAI, Bank Indonesia accreditation, and PCI-DSS Level 1 security standard.',
                        'FooterText' => '9x Forbes Asia & Indonesia Best Under a Billion Honoree',
                    ],
                ],
            ];

            foreach ($items as $item) {
                $id = DB::table('why_choose_us')->insertGetId([
                    'Tipe' => 'kapabilitas',
                    'Icon' => $item['Icon'],
                    'FootIcon' => $item['FootIcon'],
                    'FootColor' => $item['FootColor'],
                    'Judul' => $item['id']['Judul'],
                    'Deskripsi' => $item['id']['Deskripsi'],
                    'Urutan' => $item['Urutan'],
                    'Status' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                foreach (['id', 'en'] as $loc) {
                    DB::table('why_choose_us_translations')->insert([
                        'why_choose_us_id' => $id,
                        'Locale' => $loc,
                        'Judul' => $item[$loc]['Judul'],
                        'Deskripsi' => $item[$loc]['Deskripsi'],
                        'FooterText' => $item[$loc]['FooterText'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('why_choose_us', 'Tipe')) {
            DB::table('why_choose_us')->where('Tipe', 'kapabilitas')->delete();
        }

        Schema::table('why_choose_us_translations', function (Blueprint $table) {
            if (Schema::hasColumn('why_choose_us_translations', 'FooterText')) {
                $table->dropColumn('FooterText');
            }
        });

        Schema::table('why_choose_us', function (Blueprint $table) {
            $cols = array_filter(['Tipe', 'FootIcon', 'FootColor'], fn ($c) => Schema::hasColumn('why_choose_us', $c));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
