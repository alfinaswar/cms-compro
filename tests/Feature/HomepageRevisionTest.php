<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WhyChooseUs;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class HomepageRevisionTest extends TestCase
{
    use DatabaseTransactions;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\App\Http\Middleware\EnforceTrailingSlash::class);

        $this->admin = User::factory()->create();
        foreach (['homepage.view', 'homepage.create', 'homepage.edit', 'homepage.delete'] as $perm) {
            Permission::findOrCreate($perm);
        }
        $this->admin->givePermissionTo(['homepage.view', 'homepage.create', 'homepage.edit', 'homepage.delete']);
    }

    public function test_en_homepage_heading_and_seeded_capabilities_render(): void
    {
        $resId = $this->get('/id/');
        $resId->assertStatus(200);
        $resId->assertSee('Pendekatan Unik & Agil');
        $resId->assertSee('R&D Berkelas Dunia Bersama Mitra Global');
        $resId->assertSee('Paspor & Dokumen Perjalanan');
        $resId->assertSee('Cek, Bilyet Giro & Passbook');
        $resId->assertSee('Materai Pajak');
        $resId->assertSee('Promo Plus');
        $resId->assertDontSee('ICAO Doc 9303');

        $resEn = $this->get('/en/');
        $resEn->assertStatus(200);
        $resEn->assertSee('Physical Products & Digital Security Solution');
        $resEn->assertDontSee('Physical Security Products');
        $resEn->assertSee('Unique & Agile Approach');
        $resEn->assertSee('World-Class R&D with Global Partners');
        $resEn->assertSee('Passports');
        $resEn->assertSee('Banking Cards');
        $resEn->assertSee('Tax Stamps');
        $resEn->assertSee('Game Plus');
        $resEn->assertDontSee('ICAO Doc 9303');
    }

    public function test_why_choose_us_supports_kapabilitas_crud_and_index_badge(): void
    {
        $ajax = $this->actingAs($this->admin)
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->get(route('why-choose-us.index'));
        $ajax->assertStatus(200);
        $this->assertStringContainsString('Kapabilitas', (string) $ajax->getContent());

        $storeRes = $this->actingAs($this->admin)->post(route('why-choose-us.store'), [
            'Tipe' => 'kapabilitas',
            'Icon' => 'fa-solid fa-rocket',
            'FootIcon' => 'fa-solid fa-check',
            'FootColor' => 'text-emerald-600',
            'Urutan' => 99,
            'Status' => 1,
            'translations' => [
                'id' => [
                    'Judul' => 'Kapabilitas Uji ID',
                    'Deskripsi' => 'Deskripsi kapabilitas uji ID',
                    'FooterText' => 'Footer Uji ID',
                ],
                'en' => [
                    'Judul' => 'Test Capability EN',
                    'Deskripsi' => 'Test capability desc EN',
                    'FooterText' => 'Test Footer EN',
                ],
            ],
        ]);
        $storeRes->assertRedirect(route('why-choose-us.index'));

        $created = WhyChooseUs::where('Tipe', 'kapabilitas')->where('Judul', 'Kapabilitas Uji ID')->first();
        $this->assertNotNull($created);
        $this->assertEquals('fa-solid fa-check', $created->FootIcon);
        $this->assertEquals('Footer Uji ID', $created->translate('id')->FooterText);
        $this->assertEquals('Test Footer EN', $created->translate('en')->FooterText);

        $editRes = $this->actingAs($this->admin)->get(route('why-choose-us.edit', $created->id));
        $editRes->assertStatus(200);
        $editRes->assertSee('name="Tipe"', false);
        $editRes->assertSee('name="translations[id][FooterText]"', false);

        $feEn = $this->get('/en/');
        $feEn->assertSee('Test Capability EN');
        $feEn->assertSee('Test Footer EN');
    }
}
