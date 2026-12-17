<?php

namespace Tests\Feature;

use App\Http\Middleware\EnforceTrailingSlash;
use App\Models\HalamanSolusiSubpage;
use App\Models\JenisLaporanKeuangan;
use App\Models\LaporanKeuanganDetail;
use App\Models\PageSeo;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class SeoAndInvestorUploadTest extends TestCase
{
    use DatabaseTransactions;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(EnforceTrailingSlash::class);
        Cache::forget(PageSeo::CACHE_KEY);

        $this->admin = User::factory()->create();
        $perms = [
            'pengaturan-website.view',
            'pengaturan-website.edit',
            'solusi.edit',
            'investor.view',
            'investor.create',
            'investor.edit',
        ];
        foreach ($perms as $perm) {
            Permission::findOrCreate($perm);
        }
        $this->admin->givePermissionTo($perms);
    }

    protected function tearDown(): void
    {
        Cache::forget(PageSeo::CACHE_KEY);
        parent::tearDown();
    }

    public function test_page_seo_admin_page_and_frontend_override_work_with_fallback(): void
    {
        $index = $this->actingAs($this->admin)->get(route('page-seo.index'));
        $index->assertStatus(200);
        $index->assertSee('SEO Halaman');
        $index->assertSee('Homepage');
        $index->assertSee('Career');

        $homeSeo = PageSeo::where('page_key', 'homepage')->firstOrFail();
        $aboutSeo = PageSeo::where('page_key', 'about')->firstOrFail();

        $res = $this->actingAs($this->admin)->put(route('page-seo.update'), [
            'pages' => [
                $homeSeo->id => [
                    'meta_title_id' => 'Beranda Kustom ID',
                    'meta_description_id' => 'Deskripsi beranda kustom ID',
                    'meta_title_en' => 'Custom Home EN',
                    'meta_description_en' => 'Custom home description EN',
                ],
                $aboutSeo->id => [
                    'meta_title_id' => '',
                    'meta_description_id' => '',
                    'meta_title_en' => 'Custom About "EN"',
                    'meta_description_en' => 'Custom about desc EN',
                ],
            ],
        ]);
        $res->assertRedirect(route('page-seo.index'));

        $feHomeId = $this->get('/id/');
        $feHomeId->assertStatus(200);
        $feHomeId->assertSee('<title>Beranda Kustom ID</title>', false);
        $feHomeId->assertSee('content="Deskripsi beranda kustom ID"', false);

        $feHomeEn = $this->get('/en/');
        $feHomeEn->assertStatus(200);
        $feHomeEn->assertSee('<title>Custom Home EN</title>', false);
        $feHomeEn->assertSee('content="Custom home description EN"', false);

        // Quotes di-escape aman, tidak memutus atribut HTML
        $feAboutEn = $this->get('/en/about-us/');
        $feAboutEn->assertStatus(200);
        $feAboutEn->assertSee('Custom About &quot;EN&quot;', false);
        $feAboutEn->assertSee('content="Custom about desc EN"', false);
    }

    public function test_sub_solution_seo_updates_and_renders_per_locale(): void
    {
        $subpage = HalamanSolusiSubpage::with('detail.solusi')
            ->whereNotNull('Slug')
            ->where('Slug', '!=', '')
            ->where('IsPublished', true)
            ->firstOrFail();
        $parentSlug = $subpage->detail->solusi->Slug;

        $res = $this->actingAs($this->admin)->put(
            route('halaman-solusi.detail.update', encrypt($subpage->HalamanSolusiDetailId)),
            [
                'Slug' => $subpage->Slug,
                'IsPublished' => '1',
                'translations' => [
                    'id' => [
                        'Judul' => $subpage->Judul ?: 'Sub ID',
                        'SEOTitle' => 'SEO Sub ID Unik',
                        'SEODescription' => 'Meta deskripsi sub ID unik',
                    ],
                    'en' => [
                        'Judul' => 'Sub EN',
                        'SEOTitle' => 'Unique Sub EN SEO',
                        'SEODescription' => 'Unique sub EN meta description',
                    ],
                ],
            ]
        );
        $res->assertRedirect();

        $feId = $this->get("/id/solusi/{$parentSlug}/{$subpage->Slug}/");
        $feId->assertStatus(200);
        $feId->assertSee('SEO Sub ID Unik');
        $feId->assertSee('content="Meta deskripsi sub ID unik"', false);

        $feEn = $this->get("/en/solutions/{$parentSlug}/{$subpage->Slug}/");
        $feEn->assertStatus(200);
        $feEn->assertSee('Unique Sub EN SEO');
        $feEn->assertSee('content="Unique sub EN meta description"', false);
    }

    public function test_laporan_keuangan_single_file_upload_renders_bilingual_and_downloads_localized_filename(): void
    {
        Storage::fake('public');

        $jenis = JenisLaporanKeuangan::where('Slug', 'prospektus-keterbukaan-informasi')->firstOrFail();
        $fakePdf = UploadedFile::fake()->create('dokumen-asli.pdf', 120, 'application/pdf');

        $store = $this->actingAs($this->admin)->post(route('jenis-laporan.details.store', $jenis->id), [
            'Judul' => 'Prospektus Penawaran Umum 2029',
            'JudulEn' => 'Public Offering Prospectus 2029',
            'Deskripsi' => 'Ringkasan ID 2029',
            'DeskripsiEn' => 'Summary EN 2029',
            'TahunPeriode' => '2029-06-01',
            'Urutan' => 0,
            'Status' => 'Aktif',
            'PathFile' => $fakePdf,
        ]);
        $store->assertRedirect();

        $detail = LaporanKeuanganDetail::where('Judul', 'Prospektus Penawaran Umum 2029')->firstOrFail();
        $this->assertSame('BOTH', $detail->Bahasa);
        Storage::disk('public')->assertExists($detail->PathFile);

        $feId = $this->get('/id/laporan-investor/');
        $feId->assertStatus(200);
        $feId->assertSee('Prospektus Penawaran Umum 2029');
        $feId->assertSee('lang=id', false);

        $feEn = $this->get('/en/investor-relations/');
        $feEn->assertStatus(200);
        $feEn->assertSee('Public Offering Prospectus 2029');
        $feEn->assertSee('lang=en', false);

        $dlId = $this->get(route('laporan.download', ['id' => $detail->id, 'lang' => 'id']));
        $dlId->assertStatus(200);
        $dlId->assertHeader('Content-Disposition', 'attachment; filename="Prospektus Penawaran Umum 2029.pdf"');

        $dlEn = $this->get(route('laporan.download', ['id' => $detail->id, 'lang' => 'en']));
        $dlEn->assertStatus(200);
        $dlEn->assertHeader('Content-Disposition', 'attachment; filename="Public Offering Prospectus 2029.pdf"');
    }
}
