<?php

namespace Tests\Unit;

use App\Services\CertaintyFactorService;
use PHPUnit\Framework\TestCase;

class CertaintyFactorServiceTest extends TestCase
{
    private CertaintyFactorService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new CertaintyFactorService();
    }

    /**
     * UT1: CertaintyFactorService::combine [0.8, 0.32] => 0.864
     */
    public function test_ut1_combine_dua_gejala(): void
    {
        $result = $this->service->combine([0.8, 0.32]);
        $this->assertEqualsWithDelta(0.864, $result, 1e-6);
    }

    /**
     * UT2: CertaintyFactorService::combine [0.2, 0.8, 0.8] urutan apa pun => 0.968
     */
    public function test_ut2_combine_tiga_gejala_komutatif(): void
    {
        $this->assertEqualsWithDelta(0.968, $this->service->combine([0.2, 0.8, 0.8]), 1e-6);
        $this->assertEqualsWithDelta(0.968, $this->service->combine([0.8, 0.2, 0.8]), 1e-6);
        $this->assertEqualsWithDelta(0.968, $this->service->combine([0.8, 0.8, 0.2]), 1e-6);
    }

    public function test_calculate_symptom_cf_dan_kasus_kosong(): void
    {
        $this->assertEqualsWithDelta(0.32, $this->service->calculateSymptomCf(0.8, 0.4), 1e-6);
        $this->assertEqualsWithDelta(0.32, $this->service->calculateRuleCf([1.0, 0.8], 0.4), 1e-6);
        $this->assertSame(0.0, $this->service->calculateRuleCf([], 0.6));
        $this->assertSame(0.0, $this->service->combine([]));
    }
}
