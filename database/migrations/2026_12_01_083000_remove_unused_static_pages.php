<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $ids = DB::table('static_page')
            ->whereIn('PageType', ['about_us', 'faq'])
            ->pluck('id');

        if ($ids->isNotEmpty()) {
            DB::table('static_page_translation')
                ->whereIn('StaticPageId', $ids)
                ->delete();

            DB::table('static_page')
                ->whereIn('id', $ids)
                ->delete();
        }
    }

    public function down(): void
    {
        // Unused pages (about_us, faq) removed intentionally; re-seed manually if ever needed.
    }
};
