<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PenyakitRequest;
use App\Models\Penyakit;

class PenyakitController extends Controller
{
    public function index()
    {
        return view('admin.penyakit.index', [
            'penyakit' => Penyakit::urut()->get(),
        ]);
    }

    public function create()
    {
        $maxNum = Penyakit::pluck('kode')
            ->map(fn (string $k) => (int) preg_replace('/\D+/', '', $k))
            ->max() ?? 0;

        return view('admin.penyakit.create', [
            'nextKode' => 'P'.($maxNum + 1),
        ]);
    }

    public function store(PenyakitRequest $request)
    {
        Penyakit::create($request->validated());

        return redirect()
            ->route('admin.penyakit.index')
            ->with('status', 'Data berhasil disimpan.');
    }

    public function edit(Penyakit $penyakit)
    {
        return view('admin.penyakit.edit', [
            'penyakit' => $penyakit,
        ]);
    }

    public function update(PenyakitRequest $request, Penyakit $penyakit)
    {
        $penyakit->update($request->validated());

        return redirect()
            ->route('admin.penyakit.index')
            ->with('status', 'Data berhasil diperbarui.');
    }

    public function destroy(Penyakit $penyakit)
    {
        if ($penyakit->hasilDiagnosis()->exists()) {
            return redirect()
                ->route('admin.penyakit.index')
                ->with('error', 'Penyakit sudah dipakai pada riwayat konsultasi.');
        }

        $penyakit->delete();

        return redirect()
            ->route('admin.penyakit.index')
            ->with('status', 'Data berhasil dihapus.');
    }
}

