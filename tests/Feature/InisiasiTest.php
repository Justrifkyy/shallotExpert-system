<?php

namespace Tests\Feature;

use App\Models\Aturan;
use App\Models\Gejala;
use App\Models\NilaiCf;
use App\Models\Penyakit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Uji kesiapan inisiasi: halaman dasar, proteksi admin, dan isi basis pengetahuan hasil seeding.
 */
class InisiasiTest extends TestCase
{
    use RefreshDatabase;

    private function seedDatabase(): void
    {
        config(['diagnosa.admin.password' => 'rahasia-uji-123']);
        $this->seed();
    }

    public function test_halaman_publik_dan_login_dapat_dibuka(): void
    {
        $this->get('/')->assertOk();
        $this->get('/info-penyakit')->assertOk();
        $this->get('/admin/login')->assertOk();
    }

    public function test_dashboard_admin_butuh_login(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/admin/login');
    }

    public function test_seeder_mengisi_basis_pengetahuan_sesuai_proposal(): void
    {
        $this->seedDatabase();

        $this->assertSame(6, Penyakit::count());
        $this->assertSame(13, Gejala::count());
        $this->assertSame(87, Aturan::count());
        $this->assertGreaterThan(100, DB::table('detail_aturan')->count());
        $this->assertSame(32, NilaiCf::count());
        $this->assertSame('images/G1.webp', Gejala::where('kode', 'G1')->value('foto'));
        $this->assertSame('images/G13.webp', Gejala::where('kode', 'G13')->value('foto'));
    }

    public function test_cf_pakar_dihitung_dari_mb_dikurangi_md(): void
    {
        $this->seedDatabase();

        $g3 = Gejala::where('kode', 'G3')->first();
        $p1 = Penyakit::where('kode', 'P1')->first();

        $nilai = NilaiCf::where('gejala_id', $g3->id)->where('penyakit_id', $p1->id)->first();
        $this->assertEquals(0.8, $nilai->cf_pakar);

        $nilai->update(['mb' => 0.9, 'md' => 0.3]);
        $this->assertEquals(0.6, $nilai->fresh()->cf_pakar);
    }

    public function test_rumus_aturan_mengikuti_tabel_rule(): void
    {
        $this->seedDatabase();

        $r1 = Aturan::with(['gejala', 'penyakit'])->where('kode', 'R1')->first();
        $this->assertSame('IF G3 AND G1 THEN P1', $r1->rumus);
    }

    public function test_admin_dapat_login_dan_membuka_dashboard(): void
    {
        $this->seedDatabase();

        $this->post('/admin/login', ['username' => 'admin', 'password' => 'rahasia-uji-123'])
            ->assertRedirect('/admin/dashboard');

        $this->get('/admin/dashboard')->assertOk()->assertSee('Informasi Sistem');
    }

    public function test_login_gagal_menampilkan_pesan(): void
    {
        $this->seedDatabase();

        $this->from('/admin/login')
            ->post('/admin/login', ['username' => 'admin', 'password' => 'salah'])
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('username');
    }
}
