<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class PageSeo extends Model
{
    public const CACHE_KEY = 'page_seos';

    protected $table = 'page_seos';

    protected $guarded = ['id'];

    /**
     * Mapping route frontend (ID & EN) ke page_key di tabel page_seos.
     */
    public const ROUTE_MAP = [
        'frontend.main' => 'homepage',
        'frontend.about-us' => 'about',
        'frontend.about-us.id' => 'about',
        'frontend.laporan-keuangan' => 'investor_financial_report',
        'frontend.laporan-keuangan.en' => 'investor_financial_report',
        'frontend.investor.informasi-finansial' => 'investor_financial_information',
        'frontend.investor.informasi-finansial.en' => 'investor_financial_information',
        'frontend.investor.tata-kelola' => 'investor_corporate_governance',
        'frontend.investor.tata-kelola.en' => 'investor_corporate_governance',
        'frontend.investor.informasi-lainnya' => 'investor_other_information',
        'frontend.investor.informasi-lainnya.en' => 'investor_other_information',
        'frontend.contact.index' => 'contact_us',
        'frontend.contact.index.id' => 'contact_us',
        'frontend.career' => 'career',
        'frontend.career.id' => 'career',
    ];

    public static function resolveForRoute(?string $routeName): ?self
    {
        if (!$routeName || !isset(self::ROUTE_MAP[$routeName])) {
            return null;
        }

        try {
            $all = Cache::remember(self::CACHE_KEY, 3600, function () {
                if (!Schema::hasTable('page_seos')) {
                    return collect();
                }

                return self::orderBy('urutan')->get()->keyBy('page_key');
            });

            return $all->get(self::ROUTE_MAP[$routeName]);
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function getTitle(string $locale = 'id'): ?string
    {
        $val = $locale === 'en' ? $this->meta_title_en : $this->meta_title_id;

        return filled($val) ? $val : null;
    }

    public function getDescription(string $locale = 'id'): ?string
    {
        $val = $locale === 'en' ? $this->meta_description_en : $this->meta_description_id;

        return filled($val) ? $val : null;
    }
}
