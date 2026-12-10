<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\GejalaRequest;
use App\Models\Gejala;

class GejalaController extends Controller
{
    public function index()
    {
        return view('admin.gejala.index', [
            'gejala' => Gejala::urut()->get(),
        ]);
    }

    public function create()
    {
        $maxNum = Gejala::pluck('kode')
            ->map(fn (string $k) => (int) preg_replace('/\D+/', '', $k))
            ->max() ?? 0;

        return view('admin.gejala.create', [
            'nextKode' => 'G'.($maxNum + 1),
        ]);
    }

    public function store(GejalaRequest $request)
    {
        Gejala::create($request->validated());

        return redirect()
            ->route('admin.gejala.index')
            ->with('status', 'Data berhasil disimpan.');
    }

    public function edit(Gejala $gejala)
    {
        return view('admin.gejala.edit', [
            'gejala' => $gejala,
        ]);
    }

    public function update(GejalaRequest $request, Gejala $gejala)
    {
        $gejala->update($request->validated());

        return redirect()
            ->route('admin.gejala.index')
            ->with('status', 'Data berhasil diperbarui.');
    }

    public function destroy(Gejala $gejala)
    {
        $usedBy = [];

        $aturanList = $gejala->aturan()->pluck('kode')->all();
        if ($aturanList !== []) {
            $usedBy[] = 'Aturan ('.implode(', ', $aturanList).')';
        }

        if ($gejala->nilaiCf()->exists()) {
            $usedBy[] = 'Nilai CF';
        }

        if ($gejala->detailKonsultasi()->exists()) {
            $usedBy[] = 'Riwayat Konsultasi';
        }

        if ($usedBy !== []) {
            return redirect()
                ->route('admin.gejala.index')
                ->with('error', 'Data tidak dapat dihapus karena masih dipakai oleh: '.implode(', ', $usedBy).'.');
        }

        $gejala->delete();

        return redirect()
            ->route('admin.gejala.index')
            ->with('status', 'Data berhasil dihapus.');
    }
}

