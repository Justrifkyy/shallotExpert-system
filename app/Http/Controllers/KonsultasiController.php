<?php

namespace App\Http\Controllers;

use App\Http\Requests\KonsultasiRequest;
use App\Models\Gejala;
use App\Models\Konsultasi;
use App\Services\DiagnosisService;

class KonsultasiController extends Controller
{
    public function __construct(protected DiagnosisService $diagnosis)
    {
    }

    /** GET /konsultasi: form pilih gejala + tingkat keyakinan. */
    public function create()
    {
        return view('konsultasi.form', [
            'gejala' => Gejala::urut()->get(),
            'levels' => config('diagnosa.levels', []),
            'minSymptoms' => (int) config('diagnosa.min_symptoms', 2),
            'showNamaPetani' => (bool) config('diagnosa.show_nama_petani', false),
        ]);
    }

    /** POST /konsultasi: validasi, jalankan diagnosa, redirect ke hasil. */
    public function store(KonsultasiRequest $request)
    {
        $konsultasi = $this->diagnosis->diagnose(
            $request->validatedCfInput(),
            $request->input('nama_petani')
        );

        return redirect()->route('konsultasi.show', ['token' => $konsultasi->token]);
    }

    /** GET /konsultasi/{token}: halaman hasil diagnosa. */
    public function show(string $token)
    {
        $konsultasi = Konsultasi::query()
            ->with([
                'detail.gejala',
                'hasil.penyakit',
                'hasilUtama.penyakit',
            ])
            ->where('token', $token)
            ->firstOrFail();

        $hasilAll = $konsultasi->hasil;
        $utama = $konsultasi->hasilUtama ?? $hasilAll->first();

        $maxOther = (int) config('diagnosa.max_other_results', 3);
        $lainnya = $utama
            ? $hasilAll->where('id', '!=', $utama->id)->take($maxOther)->values()
            : collect();

        $seri = false;
        if ($utama && $lainnya->isNotEmpty()) {
            $firstOther = $lainnya->first();
            $seri = abs((float) $utama->nilai_cf - (float) $firstOther->nilai_cf) < 1e-6;
        }

        $levelMap = collect(config('diagnosa.levels', []))
            ->mapWithKeys(fn (array $item) => [(string) round((float) $item['value'], 2) => $item['label']])
            ->all();

        $gejalaDipilih = $konsultasi->detail
            ->sortBy(function ($d) {
                $kode = (string) ($d->gejala?->kode ?? '');

                return sprintf('%04d_%s', strlen($kode), $kode);
            })
            ->values()
            ->map(function ($d) use ($levelMap) {
                $key = (string) round((float) $d->cf_user, 2);

                return [
                    'kode' => $d->gejala?->kode ?? '-',
                    'nama' => $d->gejala?->nama ?? '-',
                    'foto_url' => $d->gejala?->foto_url,
                    'cf_user' => (float) $d->cf_user,
                    'label' => $levelMap[$key] ?? (string) $d->cf_user,
                ];
            });

        return view('konsultasi.hasil', [
            'konsultasi' => $konsultasi,
            'terdiagnosis' => $utama !== null,
            'utama' => $utama,
            'lainnya' => $lainnya,
            'seri' => $seri,
            'gejalaDipilih' => $gejalaDipilih,
        ]);
    }
}

