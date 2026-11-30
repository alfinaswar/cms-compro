<?php

namespace Tests\Feature;

use App\Models\EntitasAnak;
use App\Models\SkemaPengendali;
use App\Models\StrukturKepemilikan;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class InformasiFinansialRevisionTest extends TestCase
{
    use DatabaseTransactions;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\App\Http\Middleware\EnforceTrailingSlash::class);

        $this->admin = User::factory()->create();
        foreach (['investor.view', 'investor.create', 'investor.edit', 'investor.delete'] as $perm) {
            Permission::findOrCreate($perm);
        }
        $this->admin->givePermissionTo(['investor.view', 'investor.create', 'investor.edit', 'investor.delete']);
    }

    public function test_admin_view_has_year_filter_dual_lang_inputs_and_no_judul_bagan(): void
    {
        $res = $this->actingAs($this->admin)->get(route('admin.investor.finansial.index'));

        $res->assertStatus(200);
        $res->assertSee('id="filterTahunStrukturAdmin"', false);
        $res->assertSee('name="KategoriPemegangEn"', false);
        $res->assertSee('name="KeteranganEn"', false);
        $res->assertSee('name="BidangUsahaEn"', false);
        $res->assertDontSee('Judul Bagan');
        $res->assertDontSee('name="Judul"', false);
    }

    public function test_struktur_kepemilikan_dual_language_saves_and_renders_per_locale(): void
    {
        $res = $this->actingAs($this->admin)->post(route('admin.investor.finansial.store-struktur'), [
            'TipePemodal' => 'Pemodal Nasional',
            'KategoriPemegang' => 'Dana Pensiun Uji',
            'KategoriPemegangEn' => 'Test Pension Fund',
            'JumlahSaham' => 100000,
            'Persentase' => 1.50,
            'PeriodeBulan' => 'Maret',
            'PeriodeTahun' => '2029',
            'Urutan' => 1,
            'Status' => 'Aktif',
        ]);
        $res->assertSessionHas('success');

        $feId = $this->get('/id/laporan-investor/informasi-finansial/?tahun_kepemilikan=2029&bulan_kepemilikan=Maret');
        $feId->assertStatus(200);
        $feId->assertSee('Dana Pensiun Uji');
        $feId->assertDontSee('Test Pension Fund');

        $feEn = $this->get('/en/investor-relations/financial-information/?tahun_kepemilikan=2029&bulan_kepemilikan=Maret');
        $feEn->assertStatus(200);
        $feEn->assertSee('Test Pension Fund');
        $feEn->assertDontSee('Dana Pensiun Uji');
    }

    public function test_bagan_pengendali_updates_without_judul_and_renders_dual_lang_footnote(): void
    {
        $res = $this->actingAs($this->admin)->post(route('admin.investor.finansial.update-skema'), [
            'Keterangan' => 'Catatan kaki versi Indonesia',
            'KeteranganEn' => 'Footnote English version',
        ]);
        $res->assertSessionHas('success');

        $feId = $this->get('/id/laporan-investor/informasi-finansial/');
        $feId->assertStatus(200);
        $feId->assertSee('Catatan kaki versi Indonesia');

        $feEn = $this->get('/en/investor-relations/financial-information/');
        $feEn->assertStatus(200);
        $feEn->assertSee('Footnote English version');
    }

    public function test_entitas_anak_renders_dual_lang_bidang_usaha_and_hardcoded_tipe(): void
    {
        $res = $this->actingAs($this->admin)->post(route('admin.investor.finansial.store-entitas'), [
            'NamaEntitas' => 'PT Uji Coba Entitas',
            'Lokasi' => 'Surabaya',
            'Tipe' => 'Entitas Anak',
            'PersentaseKepemilikan' => 99.00,
            'TahunBergabung' => '2025',
            'BidangUsaha' => 'Percetakan sekuritas dan solusi digital',
            'BidangUsahaEn' => 'Security printing and digital solutions',
            'Urutan' => 99,
            'Status' => 'Aktif',
        ]);
        $res->assertSessionHas('success');

        $feId = $this->get('/id/laporan-investor/informasi-finansial/');
        $feId->assertStatus(200);
        $feId->assertSee('Percetakan sekuritas dan solusi digital');
        $feId->assertSee('Entitas Anak');

        $feEn = $this->get('/en/investor-relations/financial-information/');
        $feEn->assertStatus(200);
        $feEn->assertSee('Security printing and digital solutions');
        $feEn->assertSee('Subsidiary');
    }
}
