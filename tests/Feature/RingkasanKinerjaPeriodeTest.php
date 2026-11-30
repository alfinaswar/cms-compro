<?php

namespace Tests\Feature;

use App\Models\PengaturanKinerjaKeuangan;
use App\Models\RingkasanKinerjaNilai;
use App\Models\RingkasanKinerjaPos;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class RingkasanKinerjaPeriodeTest extends TestCase
{
    use DatabaseTransactions;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\App\Http\Middleware\EnforceTrailingSlash::class);

        $this->admin = User::factory()->create();
        $perms = [
            'investor.view',
            'investor.create',
            'investor.edit',
            'investor.delete',
        ];
        foreach ($perms as $perm) {
            Permission::findOrCreate($perm);
        }
        $this->admin->givePermissionTo($perms);
    }

    public function test_view_renders_mode_window_and_sustainable_elements(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.investor.ringkasan-kinerja.index'));

        $response->assertStatus(200);
        $response->assertSee('id="selectModeWindow"', false);
        $response->assertSee('id="wrapperJumlahTahun"', false);
        $response->assertSee('id="wrapperTahunMulai"', false);
        $response->assertSee('id="wrapperTahunSelesai"', false);
        $response->assertSee('updateModeFields', false);
    }

    public function test_update_periode_mode_otomatis_succeeds_without_tahun_mulai_and_selesai(): void
    {
        $payload = [
            'ModeWindow' => 'Otomatis',
            'JumlahTahun' => 4,
            'PertumbuhanRevenue' => '+25.0% YoY',
            'PertumbuhanProfit' => '+30.0% YoY',
            'Subjudul' => 'Kinerja 4 tahun terakhir',
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.investor.ringkasan-kinerja.update-periode'), $payload);

        $response->assertSessionHas('success');

        $pengaturan = PengaturanKinerjaKeuangan::first();
        $this->assertEquals('Otomatis', $pengaturan->ModeWindow);
        $this->assertEquals(4, $pengaturan->JumlahTahun);
        $this->assertEquals('+25.0% YoY', $pengaturan->PertumbuhanRevenue);
    }

    public function test_update_periode_mode_kustom_succeeds_without_jumlah_tahun_and_calculates_it(): void
    {
        $payload = [
            'ModeWindow' => 'Kustom',
            'TahunMulai' => 2019,
            'TahunSelesai' => 2024,
            'PertumbuhanRevenue' => '+40.0% YoY',
            'PertumbuhanProfit' => '+50.0% YoY',
            'Subjudul' => 'Rentang Kustom 2019-2024',
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.investor.ringkasan-kinerja.update-periode'), $payload);

        $response->assertSessionHas('success');

        $pengaturan = PengaturanKinerjaKeuangan::first();
        $this->assertEquals('Kustom', $pengaturan->ModeWindow);
        $this->assertEquals(2019, $pengaturan->TahunMulai);
        $this->assertEquals(2024, $pengaturan->TahunSelesai);
        $this->assertEquals(6, $pengaturan->JumlahTahun); // (2024 - 2019) + 1
    }

    public function test_update_periode_mode_kustom_validates_gte_tahun_mulai(): void
    {
        $payload = [
            'ModeWindow' => 'Kustom',
            'TahunMulai' => 2024,
            'TahunSelesai' => 2020, // Tidak valid karena lebih kecil dari TahunMulai
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.investor.ringkasan-kinerja.update-periode'), $payload);

        $response->assertSessionHasErrors(['TahunSelesai']);
    }

    public function test_frontend_en_renders_english_financial_metrics_and_notes(): void
    {
        $response = $this->get('/en/investor-relations/');

        $response->assertStatus(200);
        $response->assertSee('Revenue');
        $response->assertSee('Cost of Goods Sold');
        $response->assertSee('Gross Profit');
        $response->assertSee('Profit attributable to:');
        $response->assertSee('Owners of the Parent');
        $response->assertSee('Non-Controlling Interest');
        $response->assertSee('Net Profit for the Year');
        $response->assertSee('Basic Earnings per Share (IDR)');
        $response->assertSee('Total Current Assets');
        $response->assertSee('Total Non-Current Assets');

        $response->assertDontSee('Pendapatan Usaha');
        $response->assertDontSee('Beban Pokok Pendapatan');
        $response->assertDontSee('Laba yang dapat diatribusikan kepada:');
    }

    public function test_financial_highlight_unified_in_jenis_laporan_and_removed_from_sidebar(): void
    {
        $page = $this->actingAs($this->admin)->get(route('jenis-laporan.index'));
        $page->assertStatus(200);
        $page->assertDontSee('Ringkasan Kinerja 5 Thn');
        $page->assertDontSee('Kelola Ringkasan Kinerja (5 Thn)');

        $ajax = $this->actingAs($this->admin)
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->get(route('jenis-laporan.index'));
        $ajax->assertStatus(200);

        $rows = collect($ajax->json('data'));
        $fh = $rows->firstWhere('Slug', 'financial-highlight');
        $this->assertNotNull($fh, 'Financial Highlight row must exist in jenis_laporan_keuangan');
        $this->assertStringContainsString(route('admin.investor.ringkasan-kinerja.index'), $fh['action']);
        $this->assertStringContainsString('fa-eye', $fh['action']);
        $this->assertStringNotContainsString('fa-edit', $fh['action']);
        $this->assertStringNotContainsString('fa-trash', $fh['action']);
    }

    public function test_newly_added_pos_appears_on_frontend_id_and_en(): void
    {
        $payload = [
            'Kategori' => 'Laba Rugi',
            'NamaPos' => 'Pos Uji Baru ID',
            'NamaPosEn' => 'New Test Metric EN',
            'Satuan' => '',
            'Urutan' => '',
            'nilais' => [
                2021 => '10',
                2022 => '20',
                2023 => '',
                2024 => '-',
                2025 => '50',
            ],
        ];

        $res = $this->actingAs($this->admin)
            ->post(route('admin.investor.ringkasan-kinerja.store'), $payload);
        $res->assertSessionHas('success');

        $feId = $this->get('/id/laporan-investor/');
        $feId->assertStatus(200);
        $feId->assertSee('Pos Uji Baru ID');

        $feEn = $this->get('/en/investor-relations/');
        $feEn->assertStatus(200);
        $feEn->assertSee('New Test Metric EN');
    }
}
