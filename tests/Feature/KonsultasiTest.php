<?php

namespace Tests\Feature;

use App\Models\Gejala;
use App\Models\Konsultasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KonsultasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['diagnosa.admin.password' => 'rahasia-uji-123']);
        $this->seed();
    }

    private function gejalaId(string $kode): int
    {
        return (int) Gejala::where('kode', $kode)->value('id');
    }

    public function test_halaman_form_konsultasi_dapat_dibuka(): void
    {
        $this->get('/konsultasi')
            ->assertOk()
            ->assertSee('Konsultasi')
            ->assertSee('Tingkat Keyakinan')
            ->assertSee('Bercak daun berwarna ungu');
    }

    /**
     * BB08: Pilih 1 gejala -> ditolak dengan pesan minimal 2 gejala
     */
    public function test_bb08_pilih_satu_gejala_ditolak(): void
    {
        $g3 = $this->gejalaId('G3');

        $this->from('/konsultasi')
            ->post('/konsultasi', [
                'cf' => [$g3 => 1.0],
            ])
            ->assertRedirect('/konsultasi')
            ->assertSessionHasErrors([
                'cf' => 'Pilih minimal 2 gejala agar sistem dapat mendiagnosis.',
            ]);
    }

    /**
     * BB09: Centang gejala tanpa tingkat keyakinan -> pesan tentukan tingkat keyakinan
     */
    public function test_bb09_gejala_tanpa_tingkat_keyakinan_ditolak(): void
    {
        $g3 = $this->gejalaId('G3');
        $g1 = $this->gejalaId('G1');

        $this->from('/konsultasi')
            ->post('/konsultasi', [
                'gejala' => [$g3, $g1],
                'cf' => [
                    $g3 => 1.0,
                    $g1 => '',
                ],
            ])
            ->assertRedirect('/konsultasi')
            ->assertSessionHasErrors([
                "cf.{$g1}" => 'Tentukan tingkat keyakinan untuk gejala: G1.',
            ]);
    }

    /**
     * Keputusan D3: cf_user = 0.0 atau tidak valid ditolak
     */
    public function test_d3_tingkat_keyakinan_nol_atau_tidak_valid_ditolak(): void
    {
        $g3 = $this->gejalaId('G3');
        $g1 = $this->gejalaId('G1');

        $this->from('/konsultasi')
            ->post('/konsultasi', [
                'cf' => [
                    $g3 => 1.0,
                    $g1 => 0.0,
                ],
            ])
            ->assertRedirect('/konsultasi')
            ->assertSessionHasErrors([
                "cf.{$g1}" => 'Tingkat keyakinan tidak valid.',
            ]);
    }

    /**
     * BB10: G3=1.0 dan G1=0.8 -> R1 (0.32) + R28 (0.40) => Bercak Ungu 59,2%
     */
    public function test_bb10_diagnosa_bercak_ungu_berbasis_bobot_rule(): void
    {
        $g3 = $this->gejalaId('G3');
        $g1 = $this->gejalaId('G1');

        $response = $this->post('/konsultasi', [
            'cf' => [
                $g3 => 1.0,
                $g1 => 0.8,
            ],
        ]);

        $konsultasi = Konsultasi::with('hasilUtama.penyakit')->firstOrFail();
        $response->assertRedirect(route('konsultasi.show', ['token' => $konsultasi->token]));

        $this->assertSame('P1', $konsultasi->hasilUtama->penyakit->kode);
        $this->assertEqualsWithDelta(0.592, $konsultasi->hasilUtama->nilai_cf, 1e-4);
        $this->assertEqualsWithDelta(59.2, $konsultasi->hasilUtama->persentase, 1e-2);

        $this->get(route('konsultasi.show', ['token' => $konsultasi->token]))
            ->assertOk()
            ->assertSee('Bercak Ungu')
            ->assertSee('59,2 %');
    }

    /**
     * BB11: G3=1.0, G2=1.0, G12=1.0 -> Embun Buluk 96,8% utama, Bercak Ungu 76,0% penyakit lain
     */
    public function test_bb11_diagnosa_embun_buluk_96_8_dan_bercak_ungu_76_0(): void
    {
        $g3 = $this->gejalaId('G3');
        $g2 = $this->gejalaId('G2');
        $g12 = $this->gejalaId('G12');

        $this->post('/konsultasi', [
            'cf' => [
                $g3 => 1.0,
                $g2 => 1.0,
                $g12 => 1.0,
            ],
        ]);

        $konsultasi = Konsultasi::with(['hasil.penyakit', 'hasilUtama.penyakit'])->firstOrFail();

        $this->assertSame('P2', $konsultasi->hasilUtama->penyakit->kode);
        $this->assertEqualsWithDelta(96.8, $konsultasi->hasilUtama->persentase, 1e-2);
        $this->assertCount(2, $konsultasi->hasil);

        $this->get(route('konsultasi.show', ['token' => $konsultasi->token]))
            ->assertOk()
            ->assertSee('Embun Buluk')
            ->assertSee('96,8 %')
            ->assertSee('BERCAK UNGU')
            ->assertSee('76,0%');
    }

    /**
     * BB12: G10=1.0 dan G11=1.0 -> R78 (bobot 0.6) => Mati Pucuk 60,0%
     */
    public function test_bb12_diagnosa_mati_pucuk_60_0_persen(): void
    {
        $g10 = $this->gejalaId('G10');
        $g11 = $this->gejalaId('G11');

        $this->post('/konsultasi', [
            'cf' => [
                $g10 => 1.0,
                $g11 => 1.0,
            ],
        ]);

        $konsultasi = Konsultasi::with('hasilUtama.penyakit')->firstOrFail();
        $this->assertSame('P4', $konsultasi->hasilUtama->penyakit->kode);
        $this->assertEqualsWithDelta(60.0, $konsultasi->hasilUtama->persentase, 1e-2);
    }

    /**
     * BB13: G9=1.0 dan G10=1.0 -> R81 (bobot 0.6) => Moler / Layu Fusarium 60,0%
     */
    public function test_bb13_diagnosa_moler_60_0_persen(): void
    {
        $g9 = $this->gejalaId('G9');
        $g10 = $this->gejalaId('G10');

        $this->post('/konsultasi', [
            'cf' => [
                $g9 => 1.0,
                $g10 => 1.0,
            ],
        ]);

        $konsultasi = Konsultasi::with('hasilUtama.penyakit')->firstOrFail();
        $this->assertSame('P5', $konsultasi->hasilUtama->penyakit->kode);
        $this->assertEqualsWithDelta(60.0, $konsultasi->hasilUtama->persentase, 1e-2);
    }

    /**
     * BB14: G6=1.0 dan G8=1.0 -> R60 (0.6) & R82 (0.6) => Antraknosa 60,0% dan Bercak Daun 60,0% (seri, D4)
     */
    public function test_bb14_diagnosa_seri_antraknosa_dan_bercak_daun_60_0_persen(): void
    {
        $g6 = $this->gejalaId('G6');
        $g8 = $this->gejalaId('G8');

        $this->post('/konsultasi', [
            'cf' => [
                $g6 => 1.0,
                $g8 => 1.0,
            ],
        ]);

        $konsultasi = Konsultasi::with(['hasil.penyakit', 'hasilUtama.penyakit'])->firstOrFail();
        $this->assertSame('P3', $konsultasi->hasilUtama->penyakit->kode);
        $this->assertEqualsWithDelta(60.0, $konsultasi->hasilUtama->persentase, 1e-2);

        $this->get(route('konsultasi.show', ['token' => $konsultasi->token]))
            ->assertOk()
            ->assertSee('Antraknosa')
            ->assertSee('60,0 %')
            ->assertSee('BERCAK DAUN')
            ->assertSee('Beberapa penyakit memiliki tingkat keyakinan yang sama');
    }

    /**
     * BB15: G4 dan G7 (tidak ada rule G4+G7) -> state tidak terdiagnosis
     */
    public function test_bb15_kombinasi_gejala_tanpa_rule_tidak_terdiagnosis(): void
    {
        $g4 = $this->gejalaId('G4');
        $g7 = $this->gejalaId('G7');

        $this->post('/konsultasi', [
            'cf' => [
                $g4 => 1.0,
                $g7 => 1.0,
            ],
        ]);

        $konsultasi = Konsultasi::with('hasil')->firstOrFail();
        $this->assertCount(0, $konsultasi->hasil);

        $this->get(route('konsultasi.show', ['token' => $konsultasi->token]))
            ->assertOk()
            ->assertSee('Hasil Tidak Terdiagnosis');
    }

    /**
     * BB16: Token tidak valid -> 404
     */
    public function test_bb16_token_tidak_ditemukan_404(): void
    {
        $this->get('/konsultasi/zzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzz')
            ->assertNotFound();
    }
}
