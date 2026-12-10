<?php

namespace Tests\Unit;

use App\Models\Gejala;
use App\Services\ForwardChainingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ForwardChainingServiceTest extends TestCase
{
    use RefreshDatabase;

    private ForwardChainingService $service;

    protected function setUp(): void
    {
        parent::setUp();
        config(['diagnosa.admin.password' => 'rahasia-uji-123']);
        $this->seed();
        $this->service = new ForwardChainingService();
    }

    /**
     * UT3: ForwardChainingService::match input G3, G1 => R1 (IF G3 AND G1) dan R28 (IF G3) terpenuhi
     */
    public function test_ut3_input_g3_dan_g1_memicu_rule_p1(): void
    {
        $ids = Gejala::whereIn('kode', ['G3', 'G1'])->pluck('id')->all();

        $fired = $this->service->match($ids);
        $codes = array_column($fired, 'aturan');

        $this->assertSame(['R1', 'R28'], $codes);
        $this->assertEqualsWithDelta(0.4, $fired[0]['bobot'], 1e-6);
    }

    /**
     * UT4: ForwardChainingService::match input G1 saja => tidak ada rule terpenuhi
     */
    public function test_ut4_input_satu_gejala_tanpa_rule_tunggal_tidak_terpenuhi(): void
    {
        $ids = Gejala::whereIn('kode', ['G1'])->pluck('id')->all();

        $fired = $this->service->match($ids);

        $this->assertSame([], $fired);
    }
}
