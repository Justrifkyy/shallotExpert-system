<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\GejalaRequest;
use App\Models\Gejala;
use App\Services\CloudinaryService;
use Throwable;

class GejalaController extends Controller
{
    public function __construct(protected CloudinaryService $cloudinary)
    {
    }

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
        $data = $request->safe()->except(['foto']);

        if ($request->hasFile('foto')) {
            try {
                $data['foto'] = $this->cloudinary->uploadImage($request->file('foto'), 'gejala');
            } catch (Throwable $e) {
                return back()->withInput()->withErrors(['foto' => $e->getMessage()]);
            }
        }

        Gejala::create($data);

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
        $data = $request->safe()->except(['foto']);

        if ($request->hasFile('foto')) {
            try {
                $data['foto'] = $this->cloudinary->uploadImage($request->file('foto'), 'gejala');
            } catch (Throwable $e) {
                return back()->withInput()->withErrors(['foto' => $e->getMessage()]);
            }
        }

        $gejala->update($data);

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

