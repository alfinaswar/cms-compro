<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('page_seos')) {
            Schema::create('page_seos', function (Blueprint $table) {
                $table->id();
                $table->string('page_key', 100)->unique();
                $table->string('label', 150);
                $table->string('route_group', 80)->default('General');
                $table->unsignedSmallInteger('urutan')->default(0);
                $table->string('meta_title_id', 160)->nullable();
                $table->string('meta_description_id', 320)->nullable();
                $table->string('meta_title_en', 160)->nullable();
                $table->string('meta_description_en', 320)->nullable();
                $table->timestamps();
            });
        }

        $now = now();
        $defaults = [
            ['page_key' => 'homepage', 'label' => 'Homepage', 'route_group' => 'Utama', 'urutan' => 1],
            ['page_key' => 'about', 'label' => 'About Us', 'route_group' => 'Utama', 'urutan' => 2],
            ['page_key' => 'investor_financial_report', 'label' => 'Investor — Financial Report', 'route_group' => 'Investor', 'urutan' => 3],
            ['page_key' => 'investor_financial_information', 'label' => 'Investor — Financial Information', 'route_group' => 'Investor', 'urutan' => 4],
            ['page_key' => 'investor_corporate_governance', 'label' => 'Investor — Corporate Governance', 'route_group' => 'Investor', 'urutan' => 5],
            ['page_key' => 'investor_other_information', 'label' => 'Investor — Other Information', 'route_group' => 'Investor', 'urutan' => 6],
            ['page_key' => 'contact_us', 'label' => 'Contact Us', 'route_group' => 'Utama', 'urutan' => 7],
            ['page_key' => 'career', 'label' => 'Career', 'route_group' => 'Utama', 'urutan' => 8],
        ];

        foreach ($defaults as $row) {
            DB::table('page_seos')->updateOrInsert(
                ['page_key' => $row['page_key']],
                array_merge($row, ['created_at' => $now, 'updated_at' => $now])
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('page_seos');
    }
};
