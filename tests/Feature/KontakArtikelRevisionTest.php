<?php

namespace Tests\Feature;

use App\Http\Middleware\EnforceTrailingSlash;
use App\Models\Berita;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class KontakArtikelRevisionTest extends TestCase
{
    use DatabaseTransactions;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(EnforceTrailingSlash::class);

        $this->admin = User::factory()->create();
        Permission::findOrCreate('berita.edit');
        $this->admin->givePermissionTo('berita.edit');
    }

    public function test_en_homepage_shows_inquiry_form_company_location_and_hides_fast_response(): void
    {
        $res = $this->get('/en/');
        $res->assertStatus(200);
        $res->assertSee('Inquiry Form');
        $res->assertSee('Send Inquiry');
        $res->assertSee('name="LokasiPerusahaan"', false);
        $res->assertDontSee('Quotation Form');
        $res->assertDontSee('Fast Response < 24 Hours');
        $res->assertDontSee('Fast Response &lt; 24 Hours', false);
    }

    public function test_news_category_links_use_localized_query_param(): void
    {
        $resEn = $this->get('/en/news/');
        $resEn->assertStatus(200);
        $resEn->assertSee('?category=', false);
        $resEn->assertDontSee('?kategori=', false);

        $resEnFiltered = $this->get('/en/news/?category=Insight');
        $resEnFiltered->assertStatus(200);

        $resId = $this->get('/id/berita/');
        $resId->assertStatus(200);
        $resId->assertSee('?kategori=', false);
    }

    public function test_updating_and_publishing_berita_syncs_main_and_translations_and_renders_on_fe(): void
    {
        $berita = Berita::where('Slug', 'tes-artikel-lagi')->firstOrFail();

        $res = $this->actingAs($this->admin)->put(route('berita.update', $berita->id), [
            'Kategori' => (string) $berita->Kategori,
            'Tags' => $berita->Tags ?? '',
            'Status' => 'Draf',
            'action' => 'publish',
            'TanggalPublikasi' => '',
            'Penulis' => $berita->Penulis ?? 'Admin',
            'Judul' => 'Judul Baru ID Tes',
            'Ringkasan' => 'Ringkasan baru ID',
            'Konten' => '<p>Konten baru ID terverifikasi</p>',
            'SEOTitle' => 'SEO Title Baru ID',
            'SEODescription' => 'SEO Desc Baru ID',
            'SEOKeywords' => 'seo, baru',
            'translations' => [
                'en' => [
                    'Judul' => 'New Title EN Test',
                    'Ringkasan' => 'New summary EN',
                    'Konten' => '<p>Verified new EN content</p>',
                    'SEOTitle' => 'New SEO Title EN',
                    'SEODescription' => 'New SEO Desc EN',
                    'SEOKeywords' => 'new, seo',
                ],
            ],
        ]);

        $res->assertRedirect(route('berita.edit', $berita->Slug));
        $res->assertSessionHas('success');

        $berita->refresh();
        $this->assertSame('Diterbitkan', $berita->Status);
        $this->assertNotNull($berita->TanggalPublikasi);
        $this->assertSame('Judul Baru ID Tes', $berita->Judul);
        $this->assertStringContainsString('Konten baru ID terverifikasi', $berita->Konten);

        $idTrans = $berita->translations()->where('Locale', 'id')->first();
        $enTrans = $berita->translations()->where('Locale', 'en')->first();
        $this->assertSame('Judul Baru ID Tes', $idTrans?->Judul);
        $this->assertSame('New Title EN Test', $enTrans?->Judul);

        $feId = $this->get('/id/berita/' . $berita->Slug . '/');
        $feId->assertStatus(200);
        $feId->assertSee('Judul Baru ID Tes');
        $feId->assertSee('Konten baru ID terverifikasi');
        $feId->assertSee('?kategori=', false);

        $feEn = $this->get('/en/news/' . $berita->Slug . '/');
        $feEn->assertStatus(200);
        $feEn->assertSee('New Title EN Test');
        $feEn->assertSee('Verified new EN content');
        $feEn->assertSee('?category=', false);
        $feEn->assertDontSee('?kategori=', false);

        // Judul hanya di hero <h1>, tidak diduplikasi sebagai <h2> di body artikel
        $this->assertDoesNotMatchRegularExpression(
            '/<h2[^>]*>\s*Judul Baru ID Tes\s*<\/h2>/',
            (string) $feId->getContent()
        );
        $this->assertDoesNotMatchRegularExpression(
            '/<h2[^>]*>\s*New Title EN Test\s*<\/h2>/',
            (string) $feEn->getContent()
        );
    }

    public function test_news_page_title_follows_search_category_and_tag_with_capitalized_subtitle(): void
    {
        $searchId = $this->get('/id/berita/?search=RFID');
        $searchId->assertStatus(200);
        $searchId->assertSee('<title>Hasil Pencarian: RFID', false);
        $searchId->assertSee('Hasil Pencarian: RFID');
        $searchId->assertSee('capitalize');

        $searchEn = $this->get('/en/news/?search=RFID');
        $searchEn->assertStatus(200);
        $searchEn->assertSee('<title>Search Results: RFID', false);
        $searchEn->assertSee('Search Results: RFID');

        $catEn = $this->get('/en/news/?category=Insight');
        $catEn->assertStatus(200);
        $catEn->assertSee('<title>Category: Insight', false);
        $catEn->assertSee('Category: Insight');

        $catId = $this->get('/id/berita/?kategori=Insight');
        $catId->assertStatus(200);
        $catId->assertSee('Kategori: Insight');

        $tagId = $this->get('/id/berita/?tag=security');
        $tagId->assertStatus(200);
        $tagId->assertSee('<title>Tag: security', false);
        $tagId->assertSee('Tag: security');
    }
}
