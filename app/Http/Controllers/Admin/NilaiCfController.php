<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\NilaiCfRequest;
use App\Models\Gejala;
use App\Models\NilaiCf;
use App\Models\Penyakit;
use Illuminate\Support\Facades\DB;

class NilaiCfController extends Controller
{
    public function index()
    {
        $penyakit = Penyakit::urut()->get();
        $gejala = Gejala::with('nilaiCf')->urut()->paginate(10);

        return view('admin.nilai-cf.index', [
            'penyakit' => $penyakit,
            'gejala' => $gejala,
        ]);
    }

    public function create()
    {
        return view('admin.nilai-cf.create', [
            'gejala' => Gejala::urut()->get(),
            'penyakit' => Penyakit::urut()->get(),
        ]);
    }

    public function store(NilaiCfRequest $request)
    {
        $gejala = Gejala::findOrFail((int) $request->input('gejala_id'));
        $this->syncNilaiCf($gejala, (array) $request->input('nilai', []));

        return redirect()
            ->route('admin.nilai-cf.index')
            ->with('status', 'Data berhasil disimpan.');
    }

    public function edit(Gejala $gejala)
    {
        $gejala->load('nilaiCf');

        return view('admin.nilai-cf.edit', [
            'gejala' => $gejala,
            'penyakit' => Penyakit::urut()->get(),
            'existing' => $gejala->nilaiCf->keyBy('penyakit_id'),
        ]);
    }

    public function update(NilaiCfRequest $request, Gejala $gejala)
    {
        $this->syncNilaiCf($gejala, (array) $request->input('nilai', []));

        return redirect()
            ->route('admin.nilai-cf.index')
            ->with('status', 'Data berhasil diperbarui.');
    }

    public function destroy(Gejala $gejala)
    {
        $gejala->nilaiCf()->delete();

        return redirect()
            ->route('admin.nilai-cf.index')
            ->with('status', 'Data berhasil dihapus.');
    }

    /**
     * @param  array<int|string, array{mb?: mixed, md?: mixed}>  $nilaiInput
     */
    protected function syncNilaiCf(Gejala $gejala, array $nilaiInput): void
    {
        $validPenyakitIds = Penyakit::pluck('id')->map(fn ($id) => (int) $id)->all();

        DB::transaction(function () use ($gejala, $nilaiInput, $validPenyakitIds) {
            foreach ($validPenyakitIds as $penyakitId) {
                $pair = $nilaiInput[$penyakitId] ?? $nilaiInput[(string) $penyakitId] ?? null;
                $rawMb = is_array($pair) ? ($pair['mb'] ?? null) : null;
                $rawMd = is_array($pair) ? ($pair['md'] ?? null) : null;

                if ($rawMb === null || $rawMb === '') {
                    NilaiCf::where('gejala_id', $gejala->id)
                        ->where('penyakit_id', $penyakitId)
                        ->delete();
                    continue;
                }

                $mb = round((float) $rawMb, 2);
                $md = ($rawMd === null || $rawMd === '') ? 0.0 : round((float) $rawMd, 2);

                NilaiCf::updateOrCreate(
                    [
                        'gejala_id' => $gejala->id,
                        'penyakit_id' => $penyakitId,
                    ],
                    [
                        'mb' => $mb,
                        'md' => $md,
                    ]
                );
            }
        });
    }
}

